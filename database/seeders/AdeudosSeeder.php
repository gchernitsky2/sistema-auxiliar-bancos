<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Adeudo;
use Carbon\Carbon;

class AdeudosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adeudos = [
            // Adeudos vencidos
            [
                'tipo' => 'renta',
                'descripcion' => 'Renta de Oficina - Noviembre 2024',
                'monto' => 25000,
                'fecha_vencimiento' => Carbon::now()->subDays(5),
                'estado' => 'vencido',
                'prioridad' => 'urgente',
                'proveedor' => 'Inmobiliaria Plaza Centro',
                'numero_cuenta' => 'RC-2024-001',
                'recurrente' => true,
                'frecuencia' => 'mensual',
                'dias_alerta' => 5
            ],
            [
                'tipo' => 'luz',
                'descripcion' => 'Servicio de Energía Eléctrica',
                'monto' => 4500,
                'fecha_vencimiento' => Carbon::now()->subDays(2),
                'estado' => 'vencido',
                'prioridad' => 'alta',
                'proveedor' => 'CFE',
                'numero_cuenta' => '123456789',
                'recurrente' => true,
                'frecuencia' => 'bimestral',
                'dias_alerta' => 7
            ],
            
            // Adeudos próximos a vencer
            [
                'tipo' => 'agua',
                'descripcion' => 'Servicio de Agua Potable',
                'monto' => 850,
                'fecha_vencimiento' => Carbon::now()->addDays(3),
                'estado' => 'pendiente',
                'prioridad' => 'media',
                'proveedor' => 'SIAPA',
                'numero_cuenta' => 'AG-445566',
                'recurrente' => true,
                'frecuencia' => 'mensual',
                'dias_alerta' => 5
            ],
            [
                'tipo' => 'predial',
                'descripcion' => 'Impuesto Predial - 4to Bimestre',
                'monto' => 3200,
                'fecha_vencimiento' => Carbon::now()->addDays(7),
                'estado' => 'pendiente',
                'prioridad' => 'media',
                'proveedor' => 'Tesorería Municipal',
                'numero_cuenta' => 'PR-2024-445',
                'recurrente' => true,
                'frecuencia' => 'bimestral',
                'dias_alerta' => 10
            ],
            [
                'tipo' => 'seguro',
                'descripcion' => 'Seguro de Auto - Flotilla',
                'monto' => 15000,
                'fecha_vencimiento' => Carbon::now()->addDays(10),
                'estado' => 'pendiente',
                'prioridad' => 'alta',
                'proveedor' => 'AXA Seguros',
                'numero_cuenta' => 'POL-445566',
                'recurrente' => true,
                'frecuencia' => 'anual',
                'dias_alerta' => 15
            ],
            
            // Adeudos pendientes futuros
            [
                'tipo' => 'internet',
                'descripcion' => 'Servicio de Internet Empresarial',
                'monto' => 2500,
                'fecha_vencimiento' => Carbon::now()->addDays(15),
                'estado' => 'pendiente',
                'prioridad' => 'baja',
                'proveedor' => 'Telmex',
                'numero_cuenta' => 'INT-789456',
                'recurrente' => true,
                'frecuencia' => 'mensual',
                'dias_alerta' => 5
            ],
            [
                'tipo' => 'gas',
                'descripcion' => 'Servicio de Gas Natural',
                'monto' => 1200,
                'fecha_vencimiento' => Carbon::now()->addDays(20),
                'estado' => 'pendiente',
                'prioridad' => 'media',
                'proveedor' => 'Gas Natural',
                'numero_cuenta' => 'GAS-123789',
                'recurrente' => true,
                'frecuencia' => 'mensual',
                'dias_alerta' => 7
            ],
            [
                'tipo' => 'telefono',
                'descripcion' => 'Líneas Telefónicas Oficina',
                'monto' => 1800,
                'fecha_vencimiento' => Carbon::now()->addDays(25),
                'estado' => 'pendiente',
                'prioridad' => 'baja',
                'proveedor' => 'AT&T',
                'numero_cuenta' => 'TEL-556677',
                'recurrente' => true,
                'frecuencia' => 'mensual',
                'dias_alerta' => 5
            ],
            
            // Adeudo parcialmente pagado
            [
                'tipo' => 'renta',
                'descripcion' => 'Renta de Bodega - Octubre 2024',
                'monto' => 12000,
                'fecha_vencimiento' => Carbon::now()->subDays(30),
                'estado' => 'parcial',
                'prioridad' => 'alta',
                'proveedor' => 'Bodegas Industriales SA',
                'numero_cuenta' => 'BOD-2024-010',
                'notas' => 'Se realizó pago parcial de $6,000',
                'recurrente' => true,
                'frecuencia' => 'mensual',
                'dias_alerta' => 5
            ],
        ];

        foreach ($adeudos as $adeudo) {
            Adeudo::create($adeudo);
        }
    }
}