<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminUser = User::withTrashed()->firstOrCreate(
            ['email' => config('admin.email')],
            [
                'first_name' => config('admin.first_name'),
                'last_name' => config('admin.last_name'),
                'password' => config('admin.password'),
            ]
        );

        if ($adminUser->trashed()) {
            $adminUser->restore();
        }

        $adminUser->syncRoles(['user', 'admin']);
    }
}
