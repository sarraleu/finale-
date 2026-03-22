<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class SegmentActivite extends Model
{
   

    protected $fillable = ['code', 'description'];

    public function projets()
    {
        return $this->hasMany(Projet::class);
    }

    public function clients()
    {
        return $this->hasMany(Client::class);
    }
}
