<?php

namespace App\Http\Controllers;

use App\Contracts\IUserService;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class UserController extends Controller
{
    public function __construct(
        protected IUserService $users
    ) {}

    // index
    public function index(Request $request): AnonymousResourceCollection
    {
        $users = $this->users->listUsers($request->all());

        return UserResource::collection($users);
    }


    public function store(StoreUserRequest $request): UserResource
    {
        $user = $this->users->createUser($request->validated());

        return new UserResource($user);
    }

    public function update(UpdateUserRequest $request, User $user): UserResource
    {
        $user = $this->users->updateUser($user, $request->validated());

        return new UserResource($user);
    }

    public function destroy(User $user): Response
    {
        $this->users->deleteUser($user);

        return response()->noContent();
    }
}
