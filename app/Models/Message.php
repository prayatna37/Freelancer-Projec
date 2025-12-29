<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'thread_id',
        'sender_id',
        'body',
        'read',
    ];

    protected $with = ['attachments'];

    /**
     * Get the thread
     */
    public function thread()
    {
        return $this->belongsTo(ChatThread::class, 'thread_id');
    }

    /**
     * Get the sender
     */
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * Get attachments
     */
    public function attachments()
    {
        return $this->hasMany(MessageAttachment::class);
    }
}
