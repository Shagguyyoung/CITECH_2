<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Versement extends Model
{
    use HasFactory;

    protected $table = 'versements';

    protected $fillable = [
        'auditeur_id',
        'type_paiement',
        'montant',
        'operateur',
        'telephone',
        'reference_transaction',
        'bordereau',
        'recu_path',
        'statut',
        'date_paiement',
        'remarques',
    ];

    protected $casts = [
        'montant' => 'decimal:2',
        'date_paiement' => 'datetime',
    ];

    /**
     * Relation avec l'auditeur
     */
    public function auditeur()
    {
        return $this->belongsTo(Auditeur::class, 'auditeur_id', 'id_auditeur');
    }

    /**
     * Scope pour filtrer par statut
     */
    public function scopeEnAttente($query)
    {
        return $query->where('statut', 'en_attente');
    }

    public function scopeValide($query)
    {
        return $query->where('statut', 'valide');
    }

    public function scopeRefuse($query)
    {
        return $query->where('statut', 'refuse');
    }

    /**
     * Scope pour filtrer par type de paiement
     */
    public function scopeMobileMoney($query)
    {
        return $query->where('type_paiement', 'mobile_money');
    }

    public function scopeVirement($query)
    {
        return $query->where('type_paiement', 'virement');
    }

    public function scopeCarteBancaire($query)
    {
        return $query->where('type_paiement', 'carte_bancaire');
    }

    /**
     * Obtenir le nom de l'opérateur formaté
     */
    public function getOperateurNomAttribute()
    {
        $operateurs = [
            'orange' => 'Orange Money',
            'mtn' => 'MTN Mobile Money',
            'moov' => 'Moov Money',
            'wave' => 'Wave',
        ];

        return $operateurs[$this->operateur] ?? $this->operateur;
    }

    /**
     * Obtenir le statut formaté
     */
    public function getStatutFormatAttribute()
    {
        $statuts = [
            'en_attente' => 'En attente',
            'valide' => 'Validé',
            'refuse' => 'Refusé',
        ];

        return $statuts[$this->statut] ?? $this->statut;
    }

    /**
     * Obtenir le badge de couleur selon le statut
     */
    public function getStatutBadgeAttribute()
    {
        $badges = [
            'en_attente' => 'bg-yellow-100 text-yellow-800',
            'valide' => 'bg-green-100 text-green-800',
            'refuse' => 'bg-red-100 text-red-800',
        ];

        return $badges[$this->statut] ?? 'bg-gray-100 text-gray-800';
    }
}
