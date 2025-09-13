<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Demande extends Model
{
    use HasFactory;


    protected $fillable = [
        'user_id',
        'date_debut',
        'date_fin',
        'statut',
        'raison',
        'date_demande',
        'date_approbation',
        'remplacant',
    ];

    public function employee()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
