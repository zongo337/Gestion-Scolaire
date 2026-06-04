<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Eleve extends Model
{
    protected $fillable = [
        'nom', 
        'prenom', 
        'date_naissance', 
        'sexe', 
        'photo', 
        'nom_parent', 
        'telephone_parent', 
        'classe_id'
    ];
    public function classe(){
        return $this -> belongsTo(Classe::class);
    }
    public function paiements(){
        return $this->hasMany(Paiement::class);
    }
    public function notes(){
        return $this->hasMany(Note::class);
    }
    public function getTotalPayeAttribute()
{
    // relationLoaded vérifie si les paiements sont chargés
    if ($this->relationLoaded('paiements')) {
        return $this->paiements->sum('montant');
    }
    return $this->paiements()->sum('montant');
}

public function getResteAPayerAttribute()
{
    $frais = $this->relationLoaded('classe')
        ? $this->classe->frais_scolarite
        : $this->classe()->value('frais_scolarite');

    return $frais - $this->total_paye;
}
    
    # fonction qui calcule la moyenne
    public function getMoyenneAttribute(){
        $notes = $this->notes;
        if ($notes->isEmpty())
            return 0;

        $totalPoints = 0;
        $totalCoeff = 0;

        foreach ($notes as $note) {
            $coeff = $note->matiere->coefficient ?? 1;
            $totalPoints += $note->note * $coeff;
            $totalCoeff += $coeff;
        }

        return $totalCoeff > 0 ? round($totalPoints / $totalCoeff, 2): 0;
    }
    protected $casts = [
        'date_naissance' => 'date',
    ];

    public function getRouteKeyName(){
        return 'id';
    }
}
