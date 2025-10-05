<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movimiento;
use App\Models\CuentaBancaria;
use Carbon\Carbon;

class FlujoProyeccionesController extends Controller
{
    public function index()
    {
        return view('flujo-proyecciones.index-gray');
    }
}