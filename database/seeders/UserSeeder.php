<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Admin PKBM', 'username' => 'admin', 'email' => 'admin@example.com', 'password' => 'admin', 'role' => 'admin'],
            ['name' => 'Editor PKBM', 'username' => 'editor', 'email' => 'editor@example.com', 'password' => 'editor', 'role' => 'editor'],
        ];

        foreach ($users as $row) {
            // password otomatis di-hash oleh model User (cast 'hashed')
            User::updateOrCreate(['email' => $row['email']], $row + ['is_active' => true]);
        }
    }
}
