<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Banco;
use App\Models\CuentaBancaria;

class BancaMifelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Verificar si ya existe Banca Mifel
        $bancaMifel = Banco::where('nombre', 'Banca Mifel')->first();
        
        if (!$bancaMifel) {
            // Crear Banca Mifel
            $bancaMifel = Banco::create([
                'nombre' => 'Banca Mifel',
                'codigo' => 'MIFEL',
                'telefono' => '800-MIFEL00',
                'email' => 'contacto@mifel.com.mx',
                'direccion' => 'Av. Paseo de las Palmas 405, Lomas de Chapultepec, CDMX',
                'sitio_web' => 'https://www.mifel.com.mx',
                'activo' => true
            ]);
        }
        
        // Verificar si ya existe una cuenta principal de Banca Mifel
        $cuentaPrincipal = CuentaBancaria::where('banco_id', $bancaMifel->id)
                                         ->where('es_principal', true)
                                         ->first();
        
        if (!$cuentaPrincipal) {
            // Crear cuenta principal de Banca Mifel
            CuentaBancaria::create([
                'banco_id' => $bancaMifel->id,
                'nombre' => 'Cuenta Principal Mifel',
                'numero_cuenta' => '0123456789',
                'tipo_cuenta' => 'corriente',
                'saldo_inicial' => 100000.00,
                'moneda' => 'MXN',
                'activa' => true,
                'es_principal' => true,
                'descripcion' => 'Cuenta principal para operaciones bancarias'
            ]);
        } else {
            // Asegurar que esté marcada como principal
            $cuentaPrincipal->update(['es_principal' => true]);
        }
        
        // Desmarcar otras cuentas como principales
        CuentaBancaria::where('id', '!=', $cuentaPrincipal->id ?? 0)
                      ->update(['es_principal' => false]);
    }
}