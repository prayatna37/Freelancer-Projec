<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class JobAttachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_id',
        'path',
        'original_name',
    ];

    /**
     * Get the job that owns the attachment
     */
    public function job()
    {
        return $this->belongsTo(JobTask::class, 'job_id');
    }

    /**
     * Delete file when model is deleted
     */
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($attachment) {
            if ($attachment->path) {
                Storage::disk('public')->delete($attachment->path);
            }
        });
    }

    /**
     * Get the file URL
     */
    public function getUrlAttribute()
    {
        return Storage::url($this->path);
    }
}
