<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidature extends Model
{
    use HasFactory;

    protected $fillable = [
    // Identité
    'nom',
    'prenoms',
    'annee_naissance',
    'date_naissance',
    'lieu_naissance',
    'sexe',
    'nationalite',
    'autre_nationalite',
    'phone_candidat',
    'email_candidat',

    // Tuteur
    'nom_parent',
    'phone_parent',
    'email_parent',

    // Cursus
    'bac_type',
    'matricule',
    'num_table',
    'etablissement_origine',
    'centre_composition',
    'moyenne_gen',
    'session',
    'serie_bac',
    'mention_bac',
    'total_points',

    // Moyennes et notes
    'moy_class_fr',
    'moy_class_en',
    'moy_class_maths',
    'note_bac_fr',
    'note_bac_en',
    'note_bac_maths',

    // Spécialités et sources
    'specialites',
    'sources',

];

protected $casts = [
    'specialites' => 'array',
    'sources' => 'array',
];


}
