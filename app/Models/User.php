<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLES = [
        'Admin',
        'Supervisor',
        'TTHH',
        'TTHH Peru',
        'TTHH Colombia',
        'Gerente',
        'Contador',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'role',
        'roles',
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
     * @return list<string>
     */
    public function getRolesAttribute(): array
    {
        return $this->parseRoles($this->attributes['role'] ?? null);
    }

    /**
     * @param  string|array<int, string>|null  $value
     */
    public function setRoleAttribute(string|array|null $value): void
    {
        $this->attributes['role'] = $this->serializeRoles($value);
    }

    /**
     * @param  string|array<int, string>|null  $value
     */
    public function setRolesAttribute(string|array|null $value): void
    {
        $this->attributes['role'] = $this->serializeRoles($value);
    }

    public function hasRole(string $role): bool
    {
        return in_array($role, $this->roles, true);
    }

    /**
     * @param  array<int, string>  $roles
     */
    public function hasAnyRole(array $roles): bool
    {
        return count(array_intersect($roles, $this->roles)) > 0;
    }

    public function displayRoles(): string
    {
        return implode(', ', $this->roles);
    }

    /**
     * @param  string|array<int, string>|null  $value
     */
    private function serializeRoles(string|array|null $value): string
    {
        return implode(',', $this->normalizeRoles($value));
    }

    /**
     * @return list<string>
     */
    private function parseRoles(?string $value): array
    {
        if ($value === null || $value === '') {
            return [];
        }

        return $this->normalizeRoles(explode(',', $value));
    }

    /**
     * @param  string|array<int, string>|null  $value
     * @return list<string>
     */
    private function normalizeRoles(string|array|null $value): array
    {
        $roles = is_array($value) ? $value : [$value];

        return array_values(array_unique(array_filter(array_map(
            static fn ($role) => is_string($role) ? trim($role) : null,
            $roles
        ))));
    }
}
