<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dispute extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_id',
        'contract_id',
        'opened_by',
        'against_user_id',
        'reason',
        'description',
        'status',
        'resolution_notes',
        'refund_amount',
        'release_amount',
    ];

    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function contract()
    {
        return $this->belongsTo(Contract::class);
    }

    public function opener()
    {
        return $this->belongsTo(User::class, 'opened_by');
    }

    public function against()
    {
        return $this->belongsTo(User::class, 'against_user_id');
    }

    public function attachments()
    {
        return $this->hasMany(DisputeAttachment::class);
    }

    public function events()
    {
        return $this->hasMany(DisputeEvent::class);
    }
}
