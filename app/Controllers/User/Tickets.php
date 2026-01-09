<?php
namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\TicketModel;
use App\Models\TicketReplyModel;

class Tickets extends BaseController
{
    protected $ticketModel;
    protected $replyModel;

    public function __construct()
    {
        $this->ticketModel = new TicketModel();
        $this->replyModel = new TicketReplyModel();
        
        // Check if user is logged in
        if (!session()->get('logged_in')) {
            redirect()->to('/login')->send();
            exit;
        }
        
        // Check if user has user role
        if (session()->get('role') !== 'user') {
            redirect()->to('/admin/tickets')->send();
            exit;
        }
    }

    public function index()
    {
        $userId = session()->get('user_id');
        $data['tickets'] = $this->ticketModel->where('user_id', $userId)
                                             ->orderBy('created_at', 'DESC')
                                             ->findAll();
        
        return view('user/tickets/index', $data);
    }

    public function create()
    {
        return view('user/tickets/create');
    }

    public function store()
    {
        $validation = \Config\Services::validation();
        
        $rules = [
            'subject' => 'required|min_length[5]',
            'description' => 'required|min_length[10]',
            'attachment' => 'max_size[attachment,2048]|ext_in[attachment,pdf,doc,docx,jpg,jpeg,png]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $userId = session()->get('user_id');
        $attachmentName = null;

        // Handle file upload
        $file = $this->request->getFile('attachment');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $attachmentName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads/tickets', $attachmentName);
        }

        $ticketId = $this->ticketModel->insert([
            'user_id' => $userId,
            'subject' => $this->request->getPost('subject'),
            'description' => $this->request->getPost('description'),
            'attachment' => $attachmentName,
            'status' => 'pending'
        ]);

        // Send email notification
        $this->sendTicketCreatedEmail($ticketId);

        return redirect()->to('/user/tickets')->with('success', 'Ticket created successfully!');
    }

    public function view($id)
    {
        $userId = session()->get('user_id');
        $ticket = $this->ticketModel->where('id', $id)
                                    ->where('user_id', $userId)
                                    ->first();

        if (!$ticket) {
            return redirect()->to('/user/tickets')->with('error', 'Ticket not found');
        }

        $data['ticket'] = $ticket;
        $data['replies'] = $this->replyModel->getRepliesWithUser($id);

        return view('user/tickets/view', $data);
    }

    public function addReply($ticketId)
    {
        $userId = session()->get('user_id');
        $ticket = $this->ticketModel->where('id', $ticketId)
                                    ->where('user_id', $userId)
                                    ->first();

        if (!$ticket) {
            return redirect()->to('/user/tickets')->with('error', 'Ticket not found');
        }

        $message = $this->request->getPost('message');
        
        if (empty($message)) {
            return redirect()->back()->with('error', 'Message cannot be empty');
        }

        $this->replyModel->insert([
            'ticket_id' => $ticketId,
            'user_id' => $userId,
            'message' => $message
        ]);

        return redirect()->back()->with('success', 'Reply added successfully');
    }

   
private function sendTicketCreatedEmail($ticketId)
{
    try {
        $ticket = $this->ticketModel->find($ticketId);
        if (!$ticket) return;

        $emailConfig = config('Email');
        $email = \Config\Services::email();
        
        // Send from and to the same SMTP account
        $email->setFrom($emailConfig->SMTPUser, $emailConfig->fromName);
        $email->setTo($emailConfig->SMTPUser);
        $email->setSubject('Ticket Created: ' . $ticket['subject']);
        
        $htmlMessage = "
        <h2>Support Ticket Created</h2>
        <p>Your ticket has been created successfully.</p>
        <p><strong>Ticket ID:</strong> {$ticketId}</p>
        <p><strong>Subject:</strong> {$ticket['subject']}</p>
        <p><strong>Status:</strong> Pending</p>
        <p>An admin will review and respond to your ticket shortly.</p>
        ";
        
        $email->setMessage($htmlMessage);
        
        if (!$email->send()) {
            log_message('error', 'Ticket Created Email Failed: ' . $email->printDebugger());
        } else {
            log_message('info', 'Ticket Created Email Sent for Ticket ID: ' . $ticketId);
        }
    } catch (\Exception $e) {
        log_message('error', 'Ticket Created Email Exception: ' . $e->getMessage());
    }
}
}