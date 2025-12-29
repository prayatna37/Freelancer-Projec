<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DisputeEvent extends Model
{
    use HasFactory;

    protected $fillable = ['dispute_id', 'actor_id', 'action', 'notes'];

    public function dispute()
    {
        return $this->belongsTo(Dispute::class);
    }

    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
