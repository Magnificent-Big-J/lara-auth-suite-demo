<?php

namespace App\Contracts;

use Illuminate\Support\Collection;

interface IRoleService
{
    /**
     * Return all roles with their permissions + users count.
     *
     * @return Collection
     */
    public function listRoles(): Collection;
}
