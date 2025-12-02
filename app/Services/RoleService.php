<?php

namespace App\Services;

use App\Contracts\IRoleService;
use Illuminate\Support\Collection;
use Spatie\Permission\Models\Role;

class RoleService implements IRoleService
{
    public function listRoles(): Collection
    {
        return Role::query()
            ->with('permissions')     // eager-load permissions
            ->withCount('users')      // number of users per role
            ->orderBy('name')
            ->get();
    }
}
