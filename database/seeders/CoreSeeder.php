<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatus;
use App\Models\OrderType;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CoreSeeder extends Seeder
{
    use WithoutModelEvents;
    /**
     * Run the database seeds.
     */
    public function run(): void
    {



        $users = [
            [
                'name' => 'Gamma Admin',
                'email' => 'gamma@admin.com',
                'password' => Hash::make('password')
            ],
            [
                'name' => 'Gamma User',
                'email' => 'gamma@user.com',
                'password' => Hash::make('password')
            ]
        ];

        foreach ($users as $user) {
            $user = User::firstOrCreate(['email' => $user['email']], $user);
        }


        $types = [
            [
                'name' => 'mantenimiento',
                'description' => 'Pedidos de reparaciones',
                'color' => '#22C55E'
            ],
            [
                'name' => 'compra',
                'description' => 'Pedidos de materiales o insumos',
                'color' => '#8B5CF6'
            ],
        ];
        foreach ($types as $type) {
            OrderType::firstOrCreate(['name' => $type['name']], $type);
        }

        $statuses = [
            ['name' => 'pendiente', 'color' => '#22C55E'],
            ['name' => 'aprobado', 'color' => '#8B5CF6'],
            ['name' => 'rechazado', 'color' => '#3B82F6']
        ];
        foreach ($statuses as $status) {
            OrderStatus::firstOrCreate(['name' => $status['name']], $status);
        }


        $sectors = [
            ['name' => 'Administración', 'description' => 'Gestión administrativa y documentación', 'active' => true],
            ['name' => 'Producción', 'description' => 'Área de producción y operaciones', 'active' => true],
            ['name' => 'Mantenimiento', 'description' => 'Mantenimiento de instalaciones y equipos', 'active' => true],
            ['name' => 'Logística', 'description' => 'Gestión de almacenamiento y distribución', 'active' => true],
            ['name' => 'Recursos Humanos', 'description' => 'Gestión del personal', 'active' => true],
            ['name' => 'Sistemas', 'description' => 'Infraestructura y soporte tecnológico', 'active' => true],
            ['name' => 'Compras', 'description' => 'Adquisición de materiales e insumos', 'active' => true],
        ];

        foreach ($sectors as $sector) {
            Sector::firstOrCreate(
                ['name' => $sector['name']],
                $sector
            );
        }


        if (Order::count() == 0) {
            $users = User::all();
            $sectors = Sector::where('active', true)->get();
            $types = OrderType::where('active', true)->get();
            $statuses = OrderStatus::where('active', true)->get();

            for ($i = 0; $i < 20; $i++) {

                $type = $types->random();

                $order = Order::create([
                    'description' => 'Solicitud',
                    'priority' => fake()->randomElement(['low', 'medium', 'high']),
                    'user_id' => $users->random()->id,
                    'sector_id' => $sectors->random()->id,
                    'order_type_id' => $type->id,
                    'order_status_id' => $statuses->random()->id,
                ]);


                if ($type->name == 'compra') {
                    for ($n = 0; $n < 3; $n++) {
                        OrderItem::create([
                            'description' => fake()->word(),
                            'quantity' => rand(1, 10),
                            'unit_price' => fake()->randomFloat(2, 100, 50000),
                            'order_id' => $order->id
                        ]);
                    }
                }
            }
        }
    }
}
