<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tache extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'statut',
        'date_debut',
        'date_fin',
        'user_id',
        'categorie_id',
    ];

    public function categorie()
    {
        return $this->belongsTo(categorie::class , 'categorie_id');
    }

    public function User()
    {
        return $this->belongsTo(User::class);
    }
}
