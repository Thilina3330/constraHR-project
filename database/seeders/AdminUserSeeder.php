<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed the default Admin account.
     */
    public function run(): void
    {
        $adminEmail = strtolower(trim((string) config('app.admin_email', 'thilinamadshan33.99@gmail.com')));
        $adminPassword = (string) env('ADMIN_PASSWORD', '12345678');

        $admin = User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'System Admin',
                'password' => Hash::make($adminPassword),
                'role' => 'Admin',
                'job_role' => 'Admin',
                'status' => 'approved',
                'joined_date' => now()->toDateString(),
            ]
        );

        if (empty($admin->user_id)) {
            $admin->user_id = 'USR-' . str_pad((string) $admin->id, 4, '0', STR_PAD_LEFT);
            $admin->saveQuietly();
        }
    }
}
