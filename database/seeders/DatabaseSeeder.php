<?php

namespace Database\Seeders;

use App\Models\Persona;
use App\Models\Producto;
use App\Models\TipoProducto;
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
        $this->call(RoleSeeder::class);

        // Categorias del catalogo (basadas en los servicios de Mi Marca)
        $categorias = [];
        foreach (['Ambientación de eventos', 'Activaciones BTL', 'Material POP & Displays', 'Merchandising'] as $descripcion) {
            $categorias[$descripcion] = TipoProducto::firstOrCreate(['descripcion' => $descripcion]);
        }

        // Paquetes del prototipo
        Producto::firstOrCreate(['nombre' => 'Ambientación Hortensia'], [
            'tipo_producto_id' => $categorias['Ambientación de eventos']->id,
            'descripcion' => 'Paquete de ambientación para eventos pequeños y medianos.',
            'incluye' => [
                'Decorador x1', 'Visita de inspección', 'Planificación del espacio', 'Presupuesto',
                'Plano del evento 3D', 'Confección de la decoración',
                'Personal de montaje y desmontaje x1', 'Traslados del mobiliario',
            ],
            'precio' => 3000,
        ]);

        Producto::firstOrCreate(['nombre' => 'Ambientación Orquídea'], [
            'tipo_producto_id' => $categorias['Ambientación de eventos']->id,
            'descripcion' => 'Paquete de ambientación completo con compras y florista.',
            'incluye' => [
                'Decorador x1', 'Visita de inspección', 'Planificación del espacio', 'Presupuesto',
                'Plano del evento 3D', 'Confección de la decoración',
                'Personal de montaje y desmontaje x2', 'Traslados del mobiliario', 'Compras', 'Florista',
            ],
            'precio' => 6000,
        ]);

        // Usuarios de prueba (los roles se asignaran cuando se integre Spatie)
        $cliente = User::factory()->create([
            'name' => 'Cliente Prueba',
            'email' => 'cliente@mimarca.test',
        ]);
        Persona::create([
            'user_id' => $cliente->id,
            'es_cliente' => true,
            'es_empleado' => false,
            'primer_nombre' => 'Cliente',
            'primer_apellido' => 'Prueba',
            'correo' => $cliente->email,
            'ciudad' => 'Tegucigalpa',
            'departamento' => 'Francisco Morazán',
        ]);

        $empleado = User::factory()->create([
            'name' => 'Empleado Prueba',
            'email' => 'empleado@mimarca.test',
        ]);
        Persona::create([
            'user_id' => $empleado->id,
            'es_cliente' => false,
            'es_empleado' => true,
            'primer_nombre' => 'Empleado',
            'primer_apellido' => 'Prueba',
            'correo' => $empleado->email,
            'ciudad' => 'Tegucigalpa',
            'departamento' => 'Francisco Morazán',
        ]);
    }
}
