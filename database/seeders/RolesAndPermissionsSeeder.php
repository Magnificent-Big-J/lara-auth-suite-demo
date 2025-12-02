<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Rainwaves\LaraAuthSuite\TwoFactor\Contracts\ITwoFactorAuth;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function __construct(private ITwoFactorAuth $twofa)
    {
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear cache to avoid stale role/permission data
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $guard = 'web';

        // ─────────────────────────────────────
        // 1. Define all permissions
        // ─────────────────────────────────────
        $permissions = [
            // Dashboard
            'dashboard.view',

            // User management
            'users.view',
            'users.create',
            'users.update',
            'users.delete',

            // Role management
            'roles.view',
            'roles.manage',

            // Ticket management
            'tickets.view',          // list & view details
            'tickets.create',        // create new ticket
            'tickets.update',        // edit subject/description
            'tickets.assign',        // assign to an agent
            'tickets.change_status', // open → in_progress → closed
            'tickets.comment',       // add public comment
            'tickets.comment.internal', // internal notes (agents/managers)
            'tickets.manage',        // full ticket admin actions

            // Ticket meta (categories, priorities etc.) – optional later
            'ticket_meta.manage',
        ];

        // Create each permission (safe & idempotent)
        foreach ($permissions as $perm) {
            Permission::firstOrCreate([
                'name'       => $perm,
                'guard_name' => $guard,
            ]);
        }

        // ─────────────────────────────────────
        // 2. Define roles and their permissions
        // ─────────────────────────────────────
        $rolePermissions = [
            // Full system access
            'admin' => $permissions,

            // Manages support team, all tickets, but not system users
            'manager' => [
                'dashboard.view',

                'users.view',

                'roles.view',

                'tickets.view',
                'tickets.create',
                'tickets.update',
                'tickets.assign',
                'tickets.change_status',
                'tickets.comment',
                'tickets.comment.internal',
                'tickets.manage',

                'ticket_meta.manage',
            ],

            // Handles assigned tickets only
            'agent' => [
                'dashboard.view',

                'tickets.view',
                'tickets.create',          // can create tickets on behalf of customer if needed
                'tickets.update',
                'tickets.change_status',
                'tickets.comment',
                'tickets.comment.internal',
            ],

            // End-user / customer – sees & comments on *own* tickets (policy will enforce ownership)
            'customer' => [
                'dashboard.view',

                'tickets.view',
                'tickets.create',
                'tickets.comment',
            ],
        ];

        // Create roles & assign proper permissions
        foreach ($rolePermissions as $roleName => $perms) {
            /** @var \Spatie\Permission\Models\Role $role */
            $role = Role::firstOrCreate([
                'name'       => $roleName,
                'guard_name' => $guard,
            ]);

            $role->syncPermissions($perms);
        }

        // ─────────────────────────────────────
        // 3. Seed demo users for each role
        // ─────────────────────────────────────

        // Using updateOrCreate so we can re-run seeder and keep passwords predictable for the demo
        $this->createUserWithRole(
            email: 'admin@example.com',
            name: 'Jason Admin',
            role: 'admin'
        );

        $this->createUserWithRole(
            email: 'manager@example.com',
            name: 'Frank Manager',
            role: 'manager'
        );

        $this->createUserWithRole(
            email: 'agent1@example.com',
            name: 'Grace Smith',
            role: 'agent'
        );

        $this->createUserWithRole(
            email: 'agent2@example.com',
            name: 'Constance King',
            role: 'agent'
        );

      $customer =  $this->createUserWithRole(
            email: 'customer@example.com',
            name: 'Kim Franklin',
            role: 'customer'
        );
        $this->twofa->enableEmailOtp($customer);
        $this->twofa->sendEmailOtp($customer);
        // Refresh cache again after all changes
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    /**
     * Helper to create/update a user and ensure role is attached.
     */
    protected function createUserWithRole(string $email, string $name, string $role): User
    {
        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name'     => $name,
                // predictable demo password for all users
                'password' => Hash::make('password'),
                'email_verified_at' => Carbon::now(),
            ]
        );

        if (! $user->hasRole($role)) {
            $user->assignRole($role);
        }

        return $user;
    }
}
