<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecteurActivite extends Model
{
    protected $fillable = ['code', 'description'];

    public function clients()
    {
        return $this->hasMany(Client::class);
    }
    public function fct(SecteurActivite $secteur)
{
    return $secteur->clients;
}
}

