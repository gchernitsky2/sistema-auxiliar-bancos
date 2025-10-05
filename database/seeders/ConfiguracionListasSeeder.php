<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ConfiguracionLista;

class ConfiguracionListasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clases
        $clases = [
            'Administrativo',
            'Bancos',
            'Extraordinario',
            'Financiero',
            'GCH',
            'Impuestos',
            'Ingresos',
            'Inversión',
            'Operativo',
            'Traspaso',
            'WWW'
        ];
        
        foreach ($clases as $clase) {
            ConfiguracionLista::create([
                'tipo' => 'clase',
                'valor' => $clase,
                'clave' => str()->slug($clase, '_')
            ]);
        }
        
        // Categorías
        $categorias = [
            'Autos',
            'Bancos',
            'IMSS',
            'Nómina',
            'Personal',
            'Préstamo Socios',
            'Proveedores',
            'Rentas',
            'Seguros',
            'Servicios'
        ];
        
        foreach ($categorias as $categoria) {
            ConfiguracionLista::create([
                'tipo' => 'categoria',
                'valor' => $categoria,
                'clave' => str()->slug($categoria, '_')
            ]);
        }
        
        // Inmuebles
        $inmuebles = [
            'Isabel la Católica',
            'Monte Pelvoux',
            'Oficina Principal',
            'Bodega Central'
        ];
        
        foreach ($inmuebles as $inmueble) {
            ConfiguracionLista::create([
                'tipo' => 'inmueble',
                'valor' => $inmueble,
                'clave' => str()->slug($inmueble, '_')
            ]);
        }
        
        // Clientes
        $clientes = [
            'Cliente General',
            'Empresa ABC',
            'Corporativo XYZ',
            'Servicios Integrales'
        ];
        
        foreach ($clientes as $cliente) {
            ConfiguracionLista::create([
                'tipo' => 'cliente',
                'valor' => $cliente,
                'clave' => str()->slug($cliente, '_')
            ]);
        }
        
        // Oficinas/Locales
        $oficinasLocales = [
            'Isabel la Católica' => [
                'LOCAL A',
                'LOCAL B',
                'PISO 1',
                'PISO 2',
                'PISO 3',
                'AZOTEA'
            ],
            'Monte Pelvoux' => [
                'ESTAC. 81',
                'ESTAC. 82',
                'ESTAC. 83',
                'OFICINA'
            ]
        ];
        
        foreach ($oficinasLocales as $inmueble => $oficinas) {
            foreach ($oficinas as $oficina) {
                ConfiguracionLista::create([
                    'tipo' => 'oficina_local',
                    'valor' => $oficina,
                    'clave' => str()->slug($oficina, '_'),
                    'padre' => $inmueble
                ]);
            }
        }
        
        // Beneficiarios
        $beneficiarios = [
            'AXA Seguros',
            'Bancomer',
            'Banorte',
            'CFE',
            'Empleados',
            'GNP Seguros',
            'IMSS',
            'INFONAVIT',
            'Inmobiliaria ABC',
            'Papelería ABC',
            'Proveedor XYZ',
            'Santander',
            'SAT',
            'Servicios Generales',
            'Telmex'
        ];
        
        foreach ($beneficiarios as $beneficiario) {
            ConfiguracionLista::create([
                'tipo' => 'beneficiario',
                'valor' => $beneficiario,
                'clave' => str()->slug($beneficiario, '_')
            ]);
        }
        
        // Métodos de Pago
        $metodosPago = [
            'Cheque',
            'Depósito',
            'Efectivo',
            'SPEI',
            'Tarjeta',
            'Transferencia'
        ];
        
        foreach ($metodosPago as $metodo) {
            ConfiguracionLista::create([
                'tipo' => 'metodo_pago',
                'valor' => $metodo,
                'clave' => str()->slug($metodo, '_')
            ]);
        }
    }
}