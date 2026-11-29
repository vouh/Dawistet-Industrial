<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = config('site.admin');

        if (! User::where('email', $admin['email'])->exists()) {
            $password = $admin['password'] ?: Str::password(16, symbols: false);

            User::create([
                'name' => $admin['name'],
                'email' => $admin['email'],
                'password' => $password,
                'role' => User::SUPER_ADMIN,
            ]);

            $this->command->info("Admin account: {$admin['email']}");
            if (! $admin['password']) {
                $this->command->warn("Generated password (shown once): {$password}");
            }
        }

        // Only load the starter catalogue into an empty database.
        if (! Product::exists()) {
            $this->call(ProductSeeder::class);
        }
    }
}
