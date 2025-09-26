<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Banco;
use App\Models\CuentaBancaria;
use App\Models\TipoMovimiento;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatosInicialesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([
            'name' => 'Administrador',
            'email' => 'admin@sistema.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        $bancos = [
            [
                'nombre' => 'BBVA México',
                'codigo' => 'BBVA',
                'swift' => 'BCMRMXMM',
                'activo' => true,
            ],
            [
                'nombre' => 'Santander México',
                'codigo' => 'SANTANDER',
                'swift' => 'BMSXMXMM',
                'activo' => true,
            ],
            [
                'nombre' => 'Banamex',
                'codigo' => 'BANAMEX',
                'swift' => 'BNMXMXMM',
                'activo' => true,
            ],
            [
                'nombre' => 'Banorte',
                'codigo' => 'BANORTE',
                'swift' => 'MENOMXMT',
                'activo' => true,
            ],
            [
                'nombre' => 'HSBC México',
                'codigo' => 'HSBC',
                'swift' => 'BIMEMXMM',
                'activo' => true,
            ],
        ];

        foreach ($bancos as $bancoData) {
            $banco = Banco::create($bancoData);
            
            CuentaBancaria::create([
                'banco_id' => $banco->id,
                'numero_cuenta' => fake()->numerify('##########'),
                'nombre_cuenta' => 'Cuenta ' . $banco->nombre,
                'tipo_cuenta' => fake()->randomElement(['corriente', 'ahorros']),
                'moneda' => 'MXN',
                'saldo_inicial' => fake()->randomFloat(2, 10000, 100000),
                'saldo_actual' => fake()->randomFloat(2, 10000, 100000),
                'fecha_apertura' => fake()->dateTimeBetween('-2 years', 'now'),
                'titular' => 'Empresa Demo S.A. de C.V.',
                'activa' => true,
            ]);
        }

        $tiposMovimiento = [
            ['nombre' => 'Depósito en efectivo', 'naturaleza' => 'credito', 'codigo' => 'DEP-EF'],
            ['nombre' => 'Transferencia recibida', 'naturaleza' => 'credito', 'codigo' => 'TRANS-IN'],
            ['nombre' => 'Pago de cliente', 'naturaleza' => 'credito', 'codigo' => 'PAG-CLI'],
            ['nombre' => 'Intereses ganados', 'naturaleza' => 'credito', 'codigo' => 'INT-GAN'],
            ['nombre' => 'Retiro en efectivo', 'naturaleza' => 'debito', 'codigo' => 'RET-EF'],
            ['nombre' => 'Transferencia enviada', 'naturaleza' => 'debito', 'codigo' => 'TRANS-OUT'],
            ['nombre' => 'Pago a proveedor', 'naturaleza' => 'debito', 'codigo' => 'PAG-PROV'],
            ['nombre' => 'Comisiones bancarias', 'naturaleza' => 'debito', 'codigo' => 'COM-BANC'],
            ['nombre' => 'Pago de nómina', 'naturaleza' => 'debito', 'codigo' => 'PAG-NOM'],
            ['nombre' => 'Pago de impuestos', 'naturaleza' => 'debito', 'codigo' => 'PAG-IMP'],
        ];

        foreach ($tiposMovimiento as $tipo) {
            TipoMovimiento::create($tipo);
        }
    }
}
