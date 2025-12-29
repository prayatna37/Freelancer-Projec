<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DisputeAttachment extends Model
{
    use HasFactory;

    protected $fillable = ['dispute_id', 'path'];

    public function dispute()
    {
        return $this->belongsTo(Dispute::class);
    }
}
