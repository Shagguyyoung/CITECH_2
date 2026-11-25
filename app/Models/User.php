<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $primaryKey = 'ids';
    protected $fillable = [
        'nom',
        'prenom',
        'telephone',
        'email',
        'password',
        'statut', // ex: actif, inactif
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    protected $attributes = [
        'statut' => 'actif',
    ];

    protected $guard = 'web';

    // Relation avec les rôles (table pivot user_role)
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_role', 'user_id', 'role_id');
    }

    // Accesseur pour obtenir tous les rôles sous forme de chaîne
    public function getRolesListAttribute()
    {
        return $this->roles->pluck('name')->implode(', ');
    }

    // Accesseur pour obtenir le premier rôle (pour compatibilité)
    public function getPrimaryRoleAttribute()
    {
        return $this->roles->first()?->name ?? 'Aucun rôle';
    }

    // Vérifier si l'utilisateur a un rôle spécifique
    public function hasRole($roleName)
    {
        return $this->roles->pluck('name')->contains($roleName);
    }

    // Vérifier si l'utilisateur a une permission spécifique
    public function hasPermission($permission)
    {
        foreach ($this->roles as $role) {
            if ($role->permissions()->where('name', $permission)->exists()) {
                return true;
            }
        }
        return false;
    }

    // Obtenir le nom complet
    public function getFullNameAttribute()
    {
        return trim($this->prenom . ' ' . $this->nom);
    }
}
