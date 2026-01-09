<?php
namespace App\Models;

use CodeIgniter\Model;

class TicketReplyModel extends Model
{
    protected $table = 'ticket_replies';
    protected $primaryKey = 'id';
    protected $allowedFields = ['ticket_id', 'user_id', 'message'];
    protected $useTimestamps = false;

    public function getRepliesWithUser($ticketId)
    {
        return $this->select('ticket_replies.*, users.username, users.role')
                    ->join('users', 'users.id = ticket_replies.user_id')
                    ->where('ticket_id', $ticketId)
                    ->orderBy('ticket_replies.created_at', 'ASC')
                    ->findAll();
    }
}