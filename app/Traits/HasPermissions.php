<?php

namespace App\Traits;

trait HasPermissions
{
    /**
     * Check if the user is an admin.
     *
     * @return bool
     */
    public function isAdmin()
    {
        return $this->hasRole(\App\Models\User::ROLE_ADMIN) || (isset($this->is_admin) && $this->is_admin === true);
    }
    
    /**
     * Check if the user is a pemilik.
     *
     * @return bool
     */
    public function isPemilik()
    {
        return $this->hasRole(\App\Models\User::ROLE_PEMILIK);
    }
    /**
     * Check if the user has a specific permission.
     *
     * @param string $permission
     * @return bool
     */
    public function hasPermission($permission)
    {
        // Admin and pemilik have all permissions
        if ($this->isAdmin() || $this->isPemilik()) {
            return true;
        }

        // Check if the user has the permission directly
        $hasPermission = $this->permissions()
            ->where('slug', $permission)
            ->exists();

        if ($hasPermission) {
            return true;
        }

        // Check if the user's role has the permission
        return $this->permissions()
            ->whereHas('roles', function($query) {
                $query->where('role', $this->role);
            })
            ->where('slug', $permission)
            ->exists();
    }

    /**
     * Check if the user has any of the given permissions.
     *
     * @param array $permissions
     * @return bool
     */
    public function hasAnyPermission(array $permissions)
    {
        // Admin and pemilik have all permissions
        if ($this->isAdmin() || $this->isPemilik()) {
            return true;
        }

        foreach ($permissions as $permission) {
            if ($this->hasPermission($permission)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if the user has all of the given permissions.
     *
     * @param array $permissions
     * @return bool
     */
    public function hasAllPermissions(array $permissions)
    {
        // Admin and pemilik have all permissions
        if ($this->isAdmin() || $this->isPemilik()) {
            return true;
        }

        foreach ($permissions as $permission) {
            if (!$this->hasPermission($permission)) {
                return false;
            }
        }

        return true;
    }
}
