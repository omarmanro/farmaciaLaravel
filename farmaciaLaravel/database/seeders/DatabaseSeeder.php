<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear usuarios de prueba
        User::factory(10)->create();

        // Crear usuario administrador
        User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@farmacia.com',
        ]);

        // Crear usuario de prueba
        User::factory()->create([
            'name' => 'Usuario Test',
            'email' => 'test@example.com',
        ]);

        // Sembrar medicamentos
        $this->call([
            MedicamentoSeeder::class,
        ]);
    }
}
