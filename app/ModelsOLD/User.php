<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Role;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Support\Arr;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'image',
        'document',
        'genre',
        'civil_status',
        'date_of_birth',
        'cep',
        'street',
        'number',
        'complement',
        'state',
        'city',
        'neighborhood',
        'telephone',
        'mobile',
        'carga',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * The roles that belong to the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user');
    }
    

    // public function hasRoles($roles)
    // {
    //     $userRoles = $this->roles;
    //     return $roles->intersect($userRoles)->count();
    // }

    public function hasRoles($roles): bool
    {
        $userRoles = $this->roles;
        return $roles->intersect($userRoles)->count() > 0;
    }

    public function isAdmin(): bool
    {
        return $this->roles->contains('name', 'Admin');
    }

    public function bettings(): HasMany
    {
        return $this->hasMany(Betting::class);
    }

    public function bettingsParticipating(): BelongsToMany
    {
        return $this->belongsToMany(Betting::class, 'betting_users')
                    ->withPivot('points')
                    ->withTimestamps();
    }

    public function getRoundsAttribute()
    {
        $bettings = $this->bettings;
        $rounds = [];

        foreach ($bettings as $value) {
            $rounds[] = $value->rounds;
        }

        return Arr::collapse($rounds);
    }

    public function getPivotPointsAttribute()
    {
        return $this->pivot->points;
    }

    // public function isAdmin()
    // {
    //    return $this->hasRole("Admin");
    // }

    public function hasRole($role)
    {
        if(is_string($role)){
          $role = Role::where('name','=',$role)->firstOrFail();
        }
        
        return (boolean) $this->roles()->find($role->id);

    }
    

    public function assignRole($role)
    {
        if(is_string($role)){
          $role = Role::where('name','=',$role)->firstOrFail();
        }
        return $this->roles()->save($role);
    }

    public function removeRole($role)
    {
        if(is_string($role)){
          $role = Role::where('name','=',$role)->firstOrFail();
        }
        return $this->roles()->detach($role);
    }   

    public function hasPermission($permission)
    {
        foreach ($this->roles as $role) {
            if ($role->permissions->contains('name', $permission)) {
                return true;
            }
        }
        return false;
    }

    public function hasPermissionAcl($permission): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        return $this->roles->contains(
            fn ($role) => $role->permissions->contains('name', $permission)
        );
    }

    public function hasRoleAcl(): bool
    {
        return $this->isAdmin() || $this->hasPermissionAcl('acl');
    }


    
    public function genreTranslated(): string
    {
        return match ($this->genre) {
            'male' => 'Masculino',
            'female' => 'Feminino',
            'other' => 'Outros',
            default => '',
        };
    }

    public function civilStatusTranslated(): string
    {
        return match ($this->civil_status) {
            'single' => 'Solteiro(a)',
            'married' => 'Casado(a)',
            'divorced' => 'Divorciado(a)',
            'widowed' => 'Viúvo(a)',
            'stable_union' => 'União Estável',
            default => '',
        };
    }

    public function getFullAddressAttribute(): string
    {
        $addressParts = [
            $this->street,
            $this->number,
            $this->complement,
            $this->neighborhood,
            $this->city,
            $this->state,
            $this->cep,
        ];

        return implode(', ', array_filter($addressParts));
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
}
