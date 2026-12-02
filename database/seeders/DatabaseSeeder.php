<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Sesión 07: usuario de prueba. La clave se escribe normal:
        // el cast 'hashed' del modelo User la convierte sola (no usar Hash::make).
        User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@almacen.pe',
            'password' => 'Almacen2026',
            'rol' => 'admin',
        ]);

        $this->call([
            UsuarioSeeder::class, // Sesiones 08-09: admin y almacenero
            AlmacenSeeder::class,
            ProductoSeeder::class,
            Stock_AlmacenSeeder::class,
        ]);
    }
}
