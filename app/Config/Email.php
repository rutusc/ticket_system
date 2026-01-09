<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Email extends BaseConfig
{
    public string $fromEmail  = 'rutuujachavan@gmail.com';
    public string $fromName   = 'Ticket System';
    public string $recipients = '';

    /**
     * The "user agent"
     */
    public string $userAgent = 'CodeIgniter';

    /**
     * The mail sending protocol: mail, sendmail, smtp
     */
    public string $protocol = 'smtp';

    /**
     * The server path to Sendmail.
     */
    public string $mailPath = '/usr/sbin/sendmail';

    /**
     * SMTP Server Hostname
     */
    public string $SMTPHost = 'smtp.gmail.com';

    /**
     * SMTP Username
     */
    public string $SMTPUser = 'rutuujachavan@gmail.com';

    /**
     * SMTP Password
     */
    public string $SMTPPass = 'dahamldyvnywssdo';

    /**
     * SMTP Port
     */
    public int $SMTPPort = 587;

    /**
     * SMTP Timeout (in seconds)
     */
    public int $SMTPTimeout = 5;

    /**
     * Enable persistent SMTP connections
     */
    public bool $SMTPKeepAlive = false;

    /**
     * SMTP Encryption.
     *
     * @var string '', 'tls' or 'ssl'. 'tls' will issue a STARTTLS command
     *             to the server. 'ssl' means implicit SSL. Connection on port
     *             465 should set this to ''.
     */
    public string $SMTPCrypto = 'tls';

    /**
     * Enable word-wrap
     */
    public bool $wordWrap = true;

    /**
     * Character count to wrap at
     */
    public int $wrapChars = 76;

    /**
     * Type of mail, either 'text' or 'html'
     */
    public string $mailType = 'html';

    /**
     * Character set (utf-8, iso-8859-1, etc.)
     */
    public string $charset = 'UTF-8';

    /**
     * Whether to validate the email address
     */
    public bool $validate = false;

    /**
     * Email Priority. 1 = highest. 5 = lowest. 3 = normal
     */
    public int $priority = 3;

    /**
     * Newline character. (Use “\r\n” to comply with RFC 822)
     */
    public string $CRLF = "\r\n";

    /**
     * Newline character. (Use “\r\n” to comply with RFC 822)
     */
    public string $newline = "\r\n";

    /**
     * Enable BCC Batch Mode.
     */
    public bool $BCCBatchMode = false;

    /**
     * Number of emails in each BCC batch
     */
    public int $BCCBatchSize = 200;

    /**
     * Enable notify message from server
     */
    public bool $DSN = false;

    private function sendTicketCreatedEmail($ticketId)
    {
        try {
            $ticket = $this->ticketModel->find($ticketId);
            if (!$ticket) return;

            $user = $this->ticketModel->select('users.email, users.username')
                                      ->join('users', 'users.id = tickets.user_id')
                                      ->where('tickets.id', $ticketId)
                                      ->first();
            
            if (!$user || !$user['email']) return;

            $emailConfig = config('Email');
            $email = \Config\Services::email();
            
            // Send from admin account TO user's email
            $email->setFrom($emailConfig->SMTPUser, $emailConfig->fromName);
            $email->setTo($user['email']);
            $email->setSubject('Ticket Created: ' . $ticket['subject']);
            
            $htmlMessage = "
            <h2>Support Ticket Created</h2>
            <p>Hello {$user['username']},</p>
            <p>Your ticket has been created successfully.</p>
            <p><strong>Ticket ID:</strong> {$ticketId}</p>
            <p><strong>Subject:</strong> {$ticket['subject']}</p>
            <p><strong>Status:</strong> Pending</p>
            <p>An admin will review and respond to your ticket shortly.</p>
            ";
            
            $email->setMessage($htmlMessage);
            
            if (!$email->send()) {
                log_message('error', 'Ticket Created Email Failed to ' . $user['email'] . ': ' . $email->printDebugger());
            } else {
                log_message('info', 'Ticket Created Email Sent to ' . $user['email'] . ' for Ticket ID: ' . $ticketId);
            }
        } catch (\Exception $e) {
            log_message('error', 'Ticket Created Email Exception: ' . $e->getMessage());
        }
    }

    private function sendStatusChangeEmail($ticketId, $newStatus)
    {
        try {
            $ticket = $this->ticketModel->select('tickets.*, users.email, users.username')
                                        ->join('users', 'users.id = tickets.user_id')
                                        ->where('tickets.id', $ticketId)
                                        ->first();
            
            if (!$ticket || !$ticket['email']) return;

            $emailConfig = config('Email');
            $email = \Config\Services::email();
            
            // Send from admin account TO user's email
            $email->setFrom($emailConfig->SMTPUser, $emailConfig->fromName);
            $email->setTo($ticket['email']);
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
                log_message('error', 'Status Change Email Failed to ' . $ticket['email'] . ': ' . $email->printDebugger());
            } else {
                log_message('info', 'Status Change Email Sent to ' . $ticket['email'] . ' for Ticket ID: ' . $ticketId);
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
            
            if (!$ticket || !$ticket['email']) return;

            $emailConfig = config('Email');
            $email = \Config\Services::email();
            
            // Send from admin account TO user's email
            $email->setFrom($emailConfig->SMTPUser, $emailConfig->fromName);
            $email->setTo($ticket['email']);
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
                log_message('error', 'Admin Reply Email Failed to ' . $ticket['email'] . ': ' . $email->printDebugger());
            } else {
                log_message('info', 'Admin Reply Email Sent to ' . $ticket['email'] . ' for Ticket ID: ' . $ticketId);
            }
        } catch (\Exception $e) {
            log_message('error', 'Admin Reply Email Exception: ' . $e->getMessage());
        }
    }
}
