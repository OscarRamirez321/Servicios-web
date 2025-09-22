<?php

namespace Database\Seeders;

use App\Models\Libro;
use App\Models\Prestamo;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // --- INSERTA USUARIOS DE EJEMPLO ---
        $usuario1 = User::create([
            'nombre' => 'Juan',
            'apellido' => 'Pérez',
            'email' => 'juan.perez@mail.com',
            'password' => Hash::make('password123'), // Creamos una contraseña segura
            'tipo' => 'publico',
        ]);

        $usuario2 = User::create([
            'nombre' => 'María',
            'apellido' => 'González',
            'email' => 'maria.gonzalez@mail.com',
            'password' => Hash::make('password123'),
            'tipo' => 'docente',
        ]);

        // --- INSERTA LIBROS DE EJEMPLO ---
        $libro1 = Libro::create([
            'titulo' => 'El Güegüense',
            'autor' => 'Anónimo',
            'isbn' => '978-99924-68-00-0',
            'anio_publicacion' => 2006,
            'editorial' => 'ANH',
            'cantidad_ejemplares' => 5,
            'ejemplares_disponible' => 5,
        ]);

        $libro2 = Libro::create([
            'titulo' => 'La Mujer Habitada',
            'autor' => 'Gioconda Belli',
            'isbn' => '978-99924-68-01-7',
            'anio_publicacion' => 1988,
            'editorial' => 'Anamá',
            'cantidad_ejemplares' => 3,
            'ejemplares_disponible' => 3,
        ]);

        // --- INSERTA PRÉSTAMOS DE EJEMPLO ---
        Prestamo::create([
            'libro_id' => $libro1->libro_id,
            'usuario_id' => $usuario1->usuario_id,
            'fecha_prestamo' => now(),
            'fecha_devolucion' => now()->addDays(7), // Fecha de devolución en 7 días
            'estado' => 'pendiente',
        ]);

        Prestamo::create([
            'libro_id' => $libro2->libro_id,
            'usuario_id' => $usuario2->usuario_id,
            'fecha_prestamo' => now(),
            'fecha_devolucion' => now()->addDays(10), // Fecha de devolución en 10 días
            'estado' => 'pendiente',
        ]);
    }
}