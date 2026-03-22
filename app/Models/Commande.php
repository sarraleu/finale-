<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    protected $fillable = [
        'date',
        'projet_id',
        'plage_horaire_id',
        'mode_paiement_id',
        'programme_id',
        'produit_id',
        'quantite_liv',
        'quantite_com'
    ];

    // العلاقات
    public function projet()
    {
        return $this->belongsTo(Projet::class);
    }

    public function plageHoraire()
    {
        return $this->belongsTo(PlageHoraire::class);
    }

    public function modePaiement()
    {
        return $this->belongsTo(ModePaiement::class);
    }

    public function programme()
    {
        return $this->belongsTo(Programme::class);
    }

    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }
}
