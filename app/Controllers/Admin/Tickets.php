<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TicketModel;
use App\Models\TicketReplyModel;
use App\Models\UserModel;

class Tickets extends BaseController
{
    protected $ticketModel;
    protected $replyModel;
    protected $userModel;

    public function __construct()
    {
        $this->ticketModel = new TicketModel();
        $this->replyModel = new TicketReplyModel();
        $this->userModel = new UserModel();
        
        // Check if user is logged in and is admin
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            redirect()->to('/login')->send();
            exit;
        }
    }

    public function index()
    {
        $status = $this->request->getGet('status');
        $data['tickets'] = $this->ticketModel->getTicketsWithUser(null, $status);
        $data['currentStatus'] = $status;
        
        return view('admin/tickets/index', $data);
    }

    public function view($id)
    {
        $ticket = $this->ticketModel->select('tickets.*, users.username, users.email')
                                    ->join('users', 'users.id = tickets.user_id')
                                    ->where('tickets.id', $id)
                                    ->first();

        if (!$ticket) {
            return redirect()->to('/admin/tickets')->with('error', 'Ticket not found');
        }

        $data['ticket'] = $ticket;
        $data['replies'] = $this->replyModel->getRepliesWithUser($id);

        return view('admin/tickets/view', $data);
    }

    public function updateStatus($id)
    {
        $status = $this->request->getPost('status');
        $ticket = $this->ticketModel->find($id);
        
        if (!$ticket) {
            return redirect()->back()->with('error', 'Ticket not found');
        }

        $oldStatus = $ticket['status'];
        $this->ticketModel->update($id, ['status' => $status]);

        // Send email notification
        if ($oldStatus !== $status) {
            $this->sendStatusChangeEmail($id, $status);
        }

        return redirect()->back()->with('success', 'Status updated successfully');
    }

    public function addReply($ticketId)
    {
        $userId = session()->get('user_id');
        $message = $this->request->getPost('message');
        
        if (empty($message)) {
            return redirect()->back()->with('error', 'Message cannot be empty');
        }

        $this->replyModel->insert([
            'ticket_id' => $ticketId,
            'user_id' => $userId,
            'message' => $message
        ]);

        // Send email notification to ticket owner
        $this->sendAdminReplyEmail($ticketId);

        return redirect()->back()->with('success', 'Reply added successfully');
    }

   
private function sendStatusChangeEmail($ticketId, $newStatus)
{
    try {
        $ticket = $this->ticketModel->select('tickets.*, users.email, users.username')
                                    ->join('users', 'users.id = tickets.user_id')
                                    ->where('tickets.id', $ticketId)
                                    ->first();
        
        if (!$ticket) return;

        $emailConfig = config('Email');
        $email = \Config\Services::email();
        
        // Send from and to the same SMTP account
        $email->setFrom($emailConfig->SMTPUser, $emailConfig->fromName);
        $email->setTo($emailConfig->SMTPUser);
        $email->setSubject('Ticket Status Changed: ' . $ticket['subject']);
        
        $htmlMessage = "
        <h2>Ticket Status Updated</h2>
        <p>Hello {$ticket['username']},</p>
        <p>Your ticket status has been changed to: <strong>" . strtoupper($newStatus) . "</strong></p>
        <p><strong>Ticket:</strong> {$ticket['subject']}</p>
        <p>Please log in to your account for more details.</p>
        ";
        
        $email->setMessage($htmlMessage);
        
        if (!$email->send()) {
            log_message('error', 'Status Change Email Failed: ' . $email->printDebugger());
        } else {
            log_message('info', 'Status Change Email Sent for Ticket ID: ' . $ticketId);
        }
    } catch (\Exception $e) {
        log_message('error', 'Status Change Email Exception: ' . $e->getMessage());
    }
}

private function sendAdminReplyEmail($ticketId)
{
    try {
        $ticket = $this->ticketModel->select('tickets.*, users.email, users.username')
                                    ->join('users', 'users.id = tickets.user_id')
                                    ->where('tickets.id', $ticketId)
                                    ->first();
        
        if (!$ticket) return;

        $emailConfig = config('Email');
        $email = \Config\Services::email();
        
        // Send from and to the same SMTP account
        $email->setFrom($emailConfig->SMTPUser, $emailConfig->fromName);
        $email->setTo($emailConfig->SMTPUser);
        $email->setSubject('New Reply on Ticket: ' . $ticket['subject']);
        
        $htmlMessage = "
        <h2>New Reply on Your Ticket</h2>
        <p>Hello {$ticket['username']},</p>
        <p>An admin has replied to your support ticket.</p>
        <p><strong>Ticket:</strong> {$ticket['subject']}</p>
        <p>Please log in to your account to view the reply.</p>
        ";
        
        $email->setMessage($htmlMessage);
        
        if (!$email->send()) {
            log_message('error', 'Admin Reply Email Failed: ' . $email->printDebugger());
        } else {
            log_message('info', 'Admin Reply Email Sent for Ticket ID: ' . $ticketId);
        }
    } catch (\Exception $e) {
        log_message('error', 'Admin Reply Email Exception: ' . $e->getMessage());
    }
}
}