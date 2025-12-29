<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proposal extends Model
{
    use HasFactory;

    // Status constants
    const STATUS_SUBMITTED = 'submitted';
    const STATUS_SHORTLISTED = 'shortlisted';
    const STATUS_REJECTED = 'rejected';
    const STATUS_WITHDRAWN = 'withdrawn';

    protected $fillable = [
        'job_id',
        'freelancer_id',
        'cover_letter',
        'proposed_price',
        'proposed_timeline',
        'status',
    ];

    protected $casts = [
        'proposed_price' => 'decimal:2',
    ];

    /**
     * Get the job that owns the proposal
     */
    public function job()
    {
        return $this->belongsTo(JobTask::class, 'job_id');
    }

    /**
     * Get the freelancer that owns the proposal
     */
    public function freelancer()
    {
        return $this->belongsTo(User::class, 'freelancer_id');
    }

    // Status check methods
    public function isSubmitted()
    {
        return $this->status === self::STATUS_SUBMITTED;
    }

    public function isShortlisted()
    {
        return $this->status === self::STATUS_SHORTLISTED;
    }

    public function isRejected()
    {
        return $this->status === self::STATUS_REJECTED;
    }

    public function isWithdrawn()
    {
        return $this->status === self::STATUS_WITHDRAWN;
    }

    // Status transition methods
    public function shortlist()
    {
        $this->status = self::STATUS_SHORTLISTED;
        $this->save();
        return true;
    }

    public function reject()
    {
        $this->status = self::STATUS_REJECTED;
        $this->save();
        return true;
    }

    public function withdraw()
    {
        $this->status = self::STATUS_WITHDRAWN;
        $this->save();
        return true;
    }

    // Validation
    public static function canSubmit(User $user, JobTask $job)
    {
        // 1. Job must be OPEN
        if (!$job->isOpen()) {
            return false;
        }

        // 2. User must be freelancer
        if ($user->role !== 'freelancer') {
            return false;
        }

        // 3. Profile must be complete
        if (!$user->hasCompleteProfile()) {
            return false;
        }

        // 4. No existing proposal
        if ($job->proposals()->where('freelancer_id', $user->id)->exists()) {
            return false;
        }

        return true;
    }

    /**
     * Get status badge color
     */
    public function getStatusBadgeColor()
    {
        return match ($this->status) {
            self::STATUS_SUBMITTED => 'primary',
            self::STATUS_SHORTLISTED => 'success',
            self::STATUS_REJECTED => 'danger',
            self::STATUS_WITHDRAWN => 'secondary',
            default => 'secondary',
        };
    }
}
