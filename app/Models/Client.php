<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;


class Client extends Authenticatable

{
use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'code','raison','email','adresse','tel','fax',
        'rc','nif','nis','art',
        'wilaya_id','secteur_activite_id','password','role' ,
        'bloque','valide',// ✅ إضافة
    ];
     protected $hidden = [
        'password',
        'remember_token',
    ];
     public function isAdmin()
    {
        return $this->role === 'admin';
    }
    public function wilaya()
    {
        return $this->belongsTo(Wilaya::class);
    }

    public function secteurActivite()
    {
        return $this->belongsTo(SecteurActivite::class);
    }
 


    
}
