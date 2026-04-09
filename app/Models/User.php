<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the sales for this user
     */
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    /**
     * Get orders created by this cashier
     */
    public function createdOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'cashier_id');
    }

    /**
     * Get orders assigned to this barista
     */
    public function assignedOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'barista_id');
    }

    /**
     * Check if user has a specific role
     */
    public function hasRole($role): bool
    {
        return $this->role === $role;
    }

    /**
     * Check if user has any of the given roles
     */
    public function hasAnyRole($roles): bool
    {
        if (is_string($roles)) {
            return $this->role === $roles;
        }
        return in_array($this->role, $roles);
    }

    /**
     * Check if user is a manager
     */
    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    /**
     * Check if user is admin (same as manager)
     */
    public function isAdmin(): bool
    {
        return $this->role === 'manager';
    }

    /**
     * Check if user is a barista
     */
    public function isBarista(): bool
    {
        return $this->role === 'barista';
    }

    /**
     * Check if user is a cashier
     */
    public function isCashier(): bool
    {
        return $this->role === 'cashier';
    }

    /**
     * Check if user is active
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if user is inactive
     */
    public function isInactive(): bool
    {
        return $this->status === 'inactive';
    }

    /**
     * Deactivate the user
     */
    public function deactivate(): void
    {
        $this->update(['status' => 'inactive']);
    }

    /**
     * Reactivate the user
     */
    public function reactivate(): void
    {
        $this->update(['status' => 'active']);
    }

    /**
     * Get today's sales total
     */
    public function getTodaysSalesTotal(): float
    {
        return $this->sales()
            ->whereDate('created_at', today())
            ->sum('total');
    }

    /**
     * Get today's sales count
     */
    public function getTodaysSalesCount(): int
    {
        return $this->sales()
            ->whereDate('created_at', today())
            ->count();
    }

    /**
     * Get average sale amount
     */
    public function getAverageSale(): float
    {
        $count = $this->getTodaysSalesCount();
        if ($count === 0) {
            return 0;
        }
        return $this->getTodaysSalesTotal() / $count;
    }
}
