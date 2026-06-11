<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
     
    protected $fillable = ['name', 'email', 'password', 'role']; 
  
    public const ROLES = ['admin', 'docente', 'estudiante']; 
  
    // Roles que un usuario puede elegir al registrarse 
    public const SELF_ROLES = ['docente', 'estudiante']; 
  
    public function isAdmin(): bool 
    { 
        return $this->role === 'admin'; 
    } 
  
    public function hasRole(string ...$roles): bool 
    { 
        return in_array($this->role, $roles, true); 
    } 
}
