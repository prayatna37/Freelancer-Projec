<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avg_rating',
        'rating_count',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the freelancer profile associated with the user
     */
    public function freelancerProfile()
    {
        return $this->hasOne(FreelancerProfile::class);
    }

    /**
     * Get the client profile associated with the user
     */
    public function clientProfile()
    {
        return $this->hasOne(ClientProfile::class);
    }

    /**
     * Get the portfolios for the user
     */
    public function portfolios()
    {
        return $this->hasMany(Portfolio::class);
    }

    /**
     * Get the jobs for the user (as client)
     */
    public function jobTasks()
    {
        return $this->hasMany(JobTask::class, 'client_id');
    }

    /**
     * Get the proposals for the user (as freelancer)
     */
    public function proposals()
    {
        return $this->hasMany(Proposal::class, 'freelancer_id');
    }

    /**
     * Check if freelancer profile is complete
     */
    public function hasCompleteProfile()
    {
        if ($this->role !== 'freelancer') {
            return false;
        }

        $profile = $this->freelancerProfile;

        return $profile
            && $profile->bio
            && $profile->hourly_rate
            && $profile->skills()->count() > 0;
    }

    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'freelancer_id');
    }
}
