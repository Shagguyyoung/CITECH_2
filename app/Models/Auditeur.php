<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class Auditeur extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'auditeurs';
    protected $primaryKey = 'id_auditeur';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $guarded = [
        'id_auditeur',
    ];

    protected $hidden = [
        'mot_de_passe',
        'remember_token',
    ];

    /*
    |--------------------------------------------------------------------------
    | MUTATEUR POUR LE MOT DE PASSE
    |--------------------------------------------------------------------------
    */

    /**
     * Hash automatiquement le mot de passe lors de l'assignation
     */
    public function setMotDePasseAttribute($value)
    {
        // Ne hasher que si ce n'est pas déjà un hash
        if (!empty($value)) {
            // Vérifier si c'est déjà un hash bcrypt (commence par $2y$)
            if (!str_starts_with($value, '$2y$')) {
                $this->attributes['mot_de_passe'] = Hash::make($value);
            } else {
                $this->attributes['mot_de_passe'] = $value;
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | AUTHENTIFICATION
    |--------------------------------------------------------------------------
    */

    public function getAuthIdentifierName()
    {
        return 'id_auditeur';
    }

    public function getAuthPassword()
    {
        return $this->mot_de_passe;
    }

    public function getRememberTokenName()
    {
        return 'remember_token';
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */
  public function admission()
    {
        return $this->hasOne(Admission::class, 'auditeur_id', 'id_auditeur');
    }
    public function recrutement()
    {
        return $this->hasOne(Recrutement::class, 'auditeur_id', 'id_auditeur');
    }

    public function testAdmi()
    {
        return $this->hasOne(TestAdmi::class, 'auditeur_id', 'id_auditeur');
    }

    public function testInvitations()
    {
        return $this->hasMany(TestInvitation::class, 'auditeur_id', 'id_auditeur');
    }

    public function echeanciers()
    {
        return $this->hasMany(Echeancier::class, 'auditeur_id', 'id_auditeur');
    }

    public function classes()
    {
        return $this->belongsToMany(
            Classe::class,
            'auditeur_classe',
            'auditeur_id',
            'classe_id'
        );
    }

    public function parcoursProfessionnels()
    {
        return $this->hasMany(ParcoursProfessionnel::class, 'auditeur_id', 'id_auditeur');
    }

    public function parcours_professionnel()
    {
        return $this->hasOne(ParcoursProfessionnel::class, 'auditeur_id', 'id_auditeur');
    }

    public function experiences_professionnelles()
    {
        return $this->hasMany(ExperienceProfessionnelle::class, 'auditeur_id', 'id_auditeur');
    }

    public function parcoursUniversitaires()
    {
        return $this->hasMany(ParcoursUniversitaire::class, 'auditeur_id', 'id_auditeur');
    }

    public function parcours_universitaires()
    {
        return $this->hasMany(ParcoursUniversitaire::class, 'auditeur_id', 'id_auditeur');
    }

    public function formations()
    {
        return $this->hasMany(Formation::class, 'auditeur_id', 'id_auditeusr');
    }

    public function formations_certificats()
    {
        return $this->hasMany(FormationCertificat::class, 'auditeur_id', 'id_auditeur');
    }

    /*
    |--------------------------------------------------------------------------
    | BOOT MODEL (HOOKS)
    |--------------------------------------------------------------------------
    */

    protected static function booted()
    {
        parent::booted();

        static::created(function ($auditeur) {
            if (!self::$ignoreHooks && !$auditeur->recrutement) {
                $auditeur->recrutement()->create([
                    'recu'     => null,
                    'dossier'  => 0,
                    'refus'    => 0,
                    'prospere' => 0,
                ]);
            }
        });

        static::deleting(function ($auditeur) {
            if (self::$ignoreHooks) return;

            foreach (['extrait', 'carte_nationalite', 'photo'] as $file) {
                if ($auditeur->$file && File::exists(public_path($auditeur->$file))) {
                    File::delete(public_path($auditeur->$file));
                }
            }

            optional($auditeur->recrutement)->delete();
        });

        self::createMissingRecrutements();
    }

    /*
    |--------------------------------------------------------------------------
    | REPAIR – Recrutements manquants
    |--------------------------------------------------------------------------
    */

    protected static function createMissingRecrutements()
    {
        static $executed = false;
        if ($executed) return;
        $executed = true;

        self::doesntHave('recrutement')->each(function ($auditeur) {
            $auditeur->recrutement()->create([
                'recu'     => null,
                'dossier'  => 0,
                'refus'    => 0,
                'prospere' => 0,
            ]);
        });
    }

    public function testPassages()
    {
        return $this->hasMany(TestPassage::class, 'auditeur_id', 'id_auditeur');
    }

    public function auditeur()
    {
        return $this->belongsTo(Auditeur::class, 'auditeur_id');
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'auditeur_role', 'auditeur_id', 'role_id');
    }
    public function memoires()
{
    return $this->belongsToMany(
        Memoire::class,
        'memoire_auditeur',
        'auditeur_id',
        'memoire_id'
    );
}

    /**
     * Désactivation temporaire des hooks
     */
    public static bool $ignoreHooks = false;
}