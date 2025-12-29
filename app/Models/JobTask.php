<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobTask extends Model
{
    use HasFactory;

    protected $table = 'job_tasks';

    // State constants
    const STATE_DRAFT = 'DRAFT';
    const STATE_OPEN = 'OPEN';
    const STATE_IN_DISCUSSION = 'IN_DISCUSSION';
    const STATE_IN_PROGRESS = 'IN_PROGRESS';
    const STATE_SUBMITTED = 'SUBMITTED';
    const STATE_COMPLETED = 'COMPLETED';
    const STATE_CLOSED = 'CLOSED';
    const STATE_DISPUTED = 'DISPUTED';

    protected $fillable = [
        'client_id',
        'title',
        'category',
        'description',
        'required_skills',
        'budget_type',
        'budget_min',
        'budget_max',
        'timeline',
        'state',
        'published_at',
        'moderation_notes',
    ];

    protected $casts = [
        'required_skills' => 'array',
        'published_at' => 'datetime',
        'budget_min' => 'decimal:2',
        'budget_max' => 'decimal:2',
    ];

    /**
     * Get the client that owns the job
     */
    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    /**
     * Get the attachments for the job
     */
    public function attachments()
    {
        return $this->hasMany(JobAttachment::class, 'job_id'); // We might need to update JobAttachment foreign key or rename it
    }

    // State check methods
    public function isDraft()
    {
        return $this->state === self::STATE_DRAFT;
    }

    public function isOpen()
    {
        return $this->state === self::STATE_OPEN;
    }

    public function isInProgress()
    {
        return $this->state === self::STATE_IN_PROGRESS;
    }

    public function isCompleted()
    {
        return $this->state === self::STATE_COMPLETED;
    }

    public function isClosed()
    {
        return $this->state === self::STATE_CLOSED;
    }

    // State transition methods
    public function canSubmitForReview()
    {
        return $this->isDraft();
    }

    public function canApprove()
    {
        return $this->isDraft();
    }

    public function canReject()
    {
        return $this->isDraft();
    }

    public function submitForReview()
    {
        if ($this->canSubmitForReview()) {
            // Keep as DRAFT but mark as submitted for review
            // Admin will approve/reject
            return true;
        }
        return false;
    }

    public function approve()
    {
        if ($this->canApprove()) {
            $this->state = self::STATE_OPEN;
            $this->published_at = now();
            $this->moderation_notes = null;
            $this->save();
            return true;
        }
        return false;
    }

    public function reject($reason)
    {
        if ($this->canReject()) {
            $this->state = self::STATE_DRAFT;
            $this->moderation_notes = $reason;
            $this->published_at = null;
            $this->save();
            return true;
        }
        return false;
    }

    // Scopes
    public function scopeOpen($query)
    {
        return $query->where('state', self::STATE_OPEN);
    }

    public function scopeDrafts($query)
    {
        return $query->where('state', self::STATE_DRAFT);
    }

    public function scopePendingModeration($query)
    {
        return $query->where('state', self::STATE_DRAFT)
            ->whereNotNull('moderation_notes');
    }

    /**
     * Get the proposals for the job
     */
    public function proposals()
    {
        return $this->hasMany(Proposal::class, 'job_id'); // Assuming Proposal still has job_id
    }

    public function hasShortlistedProposals()
    {
        return $this->proposals()->where('status', Proposal::STATUS_SHORTLISTED)->exists();
    }

    public function moveToInDiscussion()
    {
        if ($this->isOpen()) {
            $this->state = self::STATE_IN_DISCUSSION;
            $this->save();
        }
    }

    /**
     * Get state badge color
     */
    public function getStateBadgeColor()
    {
        return match ($this->state) {
            self::STATE_DRAFT => 'secondary',
            self::STATE_OPEN => 'success',
            self::STATE_IN_DISCUSSION => 'info',
            self::STATE_IN_PROGRESS => 'primary',
            self::STATE_SUBMITTED => 'warning',
            self::STATE_COMPLETED => 'success',
            self::STATE_CLOSED => 'dark',
            self::STATE_DISPUTED => 'danger',
            default => 'secondary',
        };
    }
}
