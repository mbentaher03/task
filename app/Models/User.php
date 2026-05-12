<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

   protected $fillable = [
    'name', 'email', 'password', 'role',
    'avatar_url', 'skills', 'age', 'phone', 'department', 'performance'
];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['skills' => 'array'];

    public function messages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'assigned_to');
    }
}