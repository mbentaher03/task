<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'sender_id', 'content', 'type',
        'media_url', 'media_name', 'media_size_kb', 'is_pinned', 'tag', 'parent_id'
    ];

    // Relations
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function parent()
    {
        return $this->belongsTo(Message::class, 'parent_id');
    }

    public function replies()
    {
        return $this->hasMany(Message::class, 'parent_id');
    }

    public function task()
    {
        return $this->hasOne(Task::class, 'source_message_id');
    }

    // Méthodes métier (équivalent des méthodes Symfony)
    public function pinAsStep()
    {
        $this->is_pinned = true;
        $this->save();
    }

    public function unpinStep()
    {
        $this->is_pinned = false;
        $this->save();
    }

    public function addTag($tag)
    {
        $this->tag = $tag;
        $this->save();
    }

    public function __toString()
    {
        return $this->content ?? 'Message ' . $this->id;
    }
}