<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Role extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get all of the users that are assigned this role.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    /**
     * Get permissions for this role.
     * Optional: if you want to add permission management later
     */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class);
    }

    /**
     * Check if role has a specific permission.
     * Optional: if you want to add permission management later
     */
    public function hasPermission(string $permission): bool
    {
        return $this->permissions()
            ->where('slug', $permission)
            ->exists();
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Scope: Get admin role
     */
    public function scopeAdmin($query)
    {
        return $query->where('slug', 'admin');
    }

    /**
     * Scope: Get manager role
     */
    public function scopeManager($query)
    {
        return $query->where('slug', 'manager');
    }

    /**
     * Scope: Get cashier role
     */
    public function scopeCashier($query)
    {
        return $query->where('slug', 'cashier');
    }

    /**
     * Scope: Get barista role
     */
    public function scopeBarista($query)
    {
        return $query->where('slug', 'barista');
    }
}