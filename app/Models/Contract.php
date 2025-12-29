<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_id',
        'client_id',
        'freelancer_id',
        'proposal_id',
        'title',
        'status',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    const STATUS_ACTIVE = 'active';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';

    public function job()
    {
        return $this->belongsTo(JobTask::class, 'job_id');
    }

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function freelancer()
    {
        return $this->belongsTo(User::class, 'freelancer_id');
    }

    public function proposal()
    {
        return $this->belongsTo(Proposal::class);
    }

    public function milestones()
    {
        return $this->hasMany(Milestone::class);
    }

    public function isActive()
    {
        return $this->status === self::STATUS_ACTIVE;
    }
}
