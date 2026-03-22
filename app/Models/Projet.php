<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Projet extends Model
{
    protected $fillable = [
        'code','intitule','debut','fin',
        'quantite_exp','quantite_accp',
        'quantite_liv','quantite_p',
        'client_id','segment_activite_id','wilaya_id'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function segmentActivite()
    {
        return $this->belongsTo(SegmentActivite::class);
    }

    public function wilaya()
    {
        return $this->belongsTo(Wilaya::class);
    }
}

