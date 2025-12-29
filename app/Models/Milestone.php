<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Milestone extends Model
{
    use HasFactory;

    protected $fillable = [
        'contract_id',
        'title',
        'amount',
        'due_date',
        'status',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'due_date' => 'date',
    ];

    const STATUS_PENDING = 'pending';
    const STATUS_ACTIVE = 'active';
    const STATUS_SUBMITTED = 'submitted';
    const STATUS_APPROVED = 'approved';
    const STATUS_REVISION = 'revision_requested';

    public function contract()
    {
        return $this->belongsTo(Contract::class);
    }

    public function submissions()
    {
        return $this->hasMany(MilestoneSubmission::class);
    }

    public function getStatusColor()
    {
        return match ($this->status) {
            self::STATUS_ACTIVE => 'primary',
            self::STATUS_SUBMITTED => 'warning',
            self::STATUS_APPROVED => 'success',
            self::STATUS_REVISION => 'danger',
            default => 'secondary',
        };
    }
}
