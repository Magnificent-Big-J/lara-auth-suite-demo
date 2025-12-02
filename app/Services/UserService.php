<?php

namespace App\Services;

use App\Models\User;
use App\Contracts\IUserService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserService implements IUserService
{
    public function listUsers(array $filters = []): LengthAwarePaginator
    {
        $query = User::query()
            ->with(['roles', 'permissions'])
            ->orderBy('name');

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['role'])) {
            $query->whereHas('roles', fn ($q) =>
            $q->where('name', $filters['role'])
            );
        }

        return $query->paginate(15);
    }

    public function createUser(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
                'email_verified_at' => now(),
            ]);

            if (!empty($data['role'])) {
                $user->assignRole($data['role']);
            }

            return $user->load(['roles', 'permissions']);
        });
    }

    public function updateUser(User $user, array $data): User
    {
        return DB::transaction(function () use ($user, $data) {
            $user->fill([
                'name'  => $data['name']  ?? $user->name,
                'email' => $data['email'] ?? $user->email,
            ]);

            if (!empty($data['password'])) {
                $user->password = Hash::make($data['password']);
            }

            $user->save();

            if (!empty($data['role'])) {
                $user->syncRoles([$data['role']]);
            }

            return $user->load(['roles', 'permissions']);
        });
    }

    public function deleteUser(User $user): void
    {
        DB::transaction(fn () => $user->delete());
    }
}
