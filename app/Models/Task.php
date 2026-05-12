<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'source_message_id', 'assigned_to',
        'title', 'description', 'status', 'priority', 'due_date'
    ];

    protected $casts = [
        'due_date' => 'date'
    ];

    // Relations
    public function sourceMessage()
    {
        return $this->belongsTo(Message::class, 'source_message_id');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    // Méthodes métier
    public function updateStatus($status)
    {
        $this->status = $status;
        $this->save();
    }

    public function assignTo($userId)
    {
        $this->assigned_to = $userId;
        $this->save();
    }
}