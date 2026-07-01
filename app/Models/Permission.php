<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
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
     * The users that belong to the permission.
     */
    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    /**
     * Scope a query to only include permissions for a given role.
     */
    public function scopeForRole($query, $role)
    {
        return $query->whereHas('roles', function ($q) use ($role) {
            $q->where('role', $role);
        });
    }

    /**
     * Get the roles that have this permission.
     */
    public function roles()
    {
        return $this->hasMany(PermissionRole::class, 'permission_id');
    }
}
