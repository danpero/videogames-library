<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'games.view',
            'games.create',
            'games.update',
            'games.delete',
            'users.manage',
            'roles.manage',
        ];
        
        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $user = Role::findOrCreate('user', 'web');
        $editor = Role::findOrCreate('editor', 'web');
        $admin = Role::findOrCreate('admin', 'web');

        $user->syncPermissions([
            'games.view',
            'games.create',
            'games.update',
        ]);

        $editor->syncPermissions([
            'games.view',
            'games.create',
            'games.update',
        ]);

        $admin->syncPermissions($permissions);
    }
}
