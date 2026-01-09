<?php
namespace App\Models;

use CodeIgniter\Model;

class TicketModel extends Model
{
    protected $table = 'tickets';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'subject', 'description', 'attachment', 'status'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getTicketsWithUser($userId = null, $status = null)
    {
        $builder = $this->select('tickets.*, users.username, users.email')
                        ->join('users', 'users.id = tickets.user_id');
        
        if ($userId) {
            $builder->where('tickets.user_id', $userId);
        }
        
        if ($status) {
            $builder->where('tickets.status', $status);
        }
        
        return $builder->orderBy('tickets.created_at', 'DESC')->findAll();
    }
}