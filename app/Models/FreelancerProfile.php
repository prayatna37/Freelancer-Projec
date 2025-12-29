<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FreelancerProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bio',
        'hourly_rate',
        'location',
        'verification_status',
        'verification_reason',
        'doc_type',
        'doc_number',
        'doc_attachment',
    ];

    /**
     * Get the user that owns the profile
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The skills that belong to the freelancer profile
     */
    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'freelancer_skill');
    }

    /**
     * Check if profile is verified
     */
    public function isVerified()
    {
        return $this->verification_status === 'verified';
    }

    /**
     * Check if profile is pending verification
     */
    public function isPending()
    {
        return $this->verification_status === 'pending';
    }

    /**
     * Check if profile verification was rejected
     */
    public function isRejected()
    {
        return $this->verification_status === 'rejected';
    }
}
