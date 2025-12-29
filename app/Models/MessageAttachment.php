<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class MessageAttachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'message_id',
        'path',
        'original_name',
    ];

    /**
     * Get the formatted URL
     */
    public function getUrlAttribute()
    {
        return Storage::url($this->path);
    }

    /**
     * Delete file from storage when model is deleted
     */
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($attachment) {
            if ($attachment->path) {
                Storage::delete($attachment->path);
            }
        });
    }

    public function message()
    {
        return $this->belongsTo(Message::class);
    }
}
