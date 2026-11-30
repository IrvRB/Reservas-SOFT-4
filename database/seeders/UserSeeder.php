<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's users.
     */
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@reservas.test',
            'password' => 'password',
        ]);
        $admin->role = User::ROLE_ADMIN;
        $admin->save();

        foreach (['Ana Torres', 'Luis Ramírez', 'Marta Sánchez'] as $name) {
            User::factory()->create([
                'name' => $name,
                'email' => Str::slug($name, '.').'@reservas.test',
                'password' => 'password',
            ]);
        }
    }
}
