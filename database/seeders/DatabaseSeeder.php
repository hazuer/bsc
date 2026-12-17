<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ContentSeeder::class);

        if (User::exists()) {
            return;
        }

        if (blank(config('site.admin.password'))) {
            $this->command?->warn('Sin ADMIN_PASSWORD en .env. Crea el usuario con: php artisan make:filament-user');

            return;
        }

        User::create(config('site.admin'));
    }
}
