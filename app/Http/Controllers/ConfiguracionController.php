<?php

namespace App\Http\Controllers;

use App\Models\ConfiguracionLista;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ConfiguracionController extends Controller
{
    public function index()
    {
        $clases = ConfiguracionLista::obtenerLista('clase');
        $categorias = ConfiguracionLista::obtenerLista('categoria');
        $inmuebles = ConfiguracionLista::obtenerLista('inmueble');
        $clientes = ConfiguracionLista::obtenerLista('cliente');
        $oficinasLocales = ConfiguracionLista::tipo('oficina_local')->activo()->ordenado()->get()->groupBy('padre');
        $beneficiarios = ConfiguracionLista::obtenerLista('beneficiario');
        $metodosPago = ConfiguracionLista::obtenerLista('metodo_pago');
        
        return view('configuracion.index', compact(
            'clases',
            'categorias', 
            'inmuebles',
            'clientes',
            'oficinasLocales',
            'beneficiarios',
            'metodosPago'
        ));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipo' => 'required|string',
            'valor' => 'required|string',
            'padre' => 'nullable|string'
        ]);
        
        $clave = Str::slug($validated['valor'], '_');
        
        ConfiguracionLista::create([
            'tipo' => $validated['tipo'],
            'valor' => $validated['valor'],
            'clave' => $clave,
            'padre' => $validated['padre'] ?? null
        ]);
        
        return response()->json(['success' => true, 'message' => 'Item agregado correctamente']);
    }
    
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'valor' => 'required|string',
            'website' => 'nullable|string',
            'telefono' => 'nullable|string',
            'atencion' => 'nullable|string',
            'email' => 'nullable|email',
            'direccion' => 'nullable|string',
            'rfc' => 'nullable|string',
            'notas' => 'nullable|string'
        ]);
        
        $item = ConfiguracionLista::findOrFail($id);
        $item->valor = $validated['valor'];
        $item->clave = Str::slug($validated['valor'], '_');
        
        // Update details if provided
        if ($request->has('website')) $item->website = $validated['website'];
        if ($request->has('telefono')) $item->telefono = $validated['telefono'];
        if ($request->has('atencion')) $item->atencion = $validated['atencion'];
        if ($request->has('email')) $item->email = $validated['email'];
        if ($request->has('direccion')) $item->direccion = $validated['direccion'];
        if ($request->has('rfc')) $item->rfc = $validated['rfc'];
        if ($request->has('notas')) $item->notas = $validated['notas'];
        
        $item->save();
        
        return response()->json(['success' => true, 'message' => 'Item actualizado correctamente']);
    }
    
    public function show($id)
    {
        $item = ConfiguracionLista::findOrFail($id);
        return response()->json($item);
    }
    
    public function destroy($id)
    {
        $item = ConfiguracionLista::findOrFail($id);
        $item->delete();
        
        return response()->json(['success' => true, 'message' => 'Item eliminado correctamente']);
    }
    
    public function obtenerLista($tipo)
    {
        $items = ConfiguracionLista::obtenerLista($tipo);
        return response()->json($items);
    }
}