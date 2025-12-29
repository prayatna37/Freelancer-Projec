<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatThread extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_id',
        'client_id',
        'freelancer_id',
        'status',
    ];

    /**
     * Get the job for this thread
     */
    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    /**
     * Get the client
     */
    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    /**
     * Get the freelancer
     */
    public function freelancer()
    {
        return $this->belongsTo(User::class, 'freelancer_id');
    }

    /**
     * Get messages for this thread
     */
    public function messages()
    {
        return $this->hasMany(Message::class, 'thread_id');
    }

    /**
     * Scope for getting threads accessible by a user
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('client_id', $userId)
            ->orWhere('freelancer_id', $userId);
    }

    /**
     * Archive the thread
     */
    public function archive()
    {
        $this->update(['status' => 'archived']);
    }

    /**
     * Mark messages as read for a user
     */
    public function markAsRead($userId)
    {
        $this->messages()
            ->where('sender_id', '!=', $userId)
            ->where('read', false)
            ->update(['read' => true]);
    }
}
