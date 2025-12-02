<?php

namespace App\Http\Controllers;

use App\Contracts\IRoleService;
use App\Http\Resources\RoleResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class RoleController extends Controller
{
    public function __construct(
        protected IRoleService $roles
    ) {
    }

    /**
     * GET /api/v1/roles
     * Requires: roles.view
     */
    public function index(Request $request): AnonymousResourceCollection
    {

        $roles = $this->roles->listRoles();

        return RoleResource::collection($roles);
    }
}
