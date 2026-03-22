<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReclamationDetail extends Model
{
    protected $fillable = [
        'reclamation_id',
        'sender_type',
        'type',
        'message'
    ];

    public function reclamation()
    {
        return $this->belongsTo(Reclamation::class);
    }
}
