<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Banco;

class BancoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bancos = Banco::with('cuentas')->orderBy('nombre')->paginate(10);
        return view('bancos.index', compact('bancos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('bancos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'codigo' => 'nullable|string|max:20',
            'swift' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'sitio_web' => 'nullable|url|max:255',
            'activo' => 'boolean'
        ]);

        Banco::create($validated);

        return redirect()->route('bancos.index')
            ->with('success', 'Banco creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $banco = Banco::with('cuentasBancarias')->findOrFail($id);
        return view('bancos.show', compact('banco'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $banco = Banco::findOrFail($id);
        return view('bancos.edit', compact('banco'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'codigo' => 'nullable|string|max:20',
            'swift' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'sitio_web' => 'nullable|url|max:255',
            'activo' => 'boolean'
        ]);

        $banco = Banco::findOrFail($id);
        $banco->update($validated);

        return redirect()->route('bancos.index')
            ->with('success', 'Banco actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $banco = Banco::findOrFail($id);
        
        if ($banco->cuentasBancarias()->exists()) {
            return redirect()->route('bancos.index')
                ->with('error', 'No se puede eliminar el banco porque tiene cuentas asociadas.');
        }
        
        $banco->delete();

        return redirect()->route('bancos.index')
            ->with('success', 'Banco eliminado exitosamente.');
    }
    
    /**
     * Update a single field via AJAX
     */
    public function updateField(Request $request, string $id)
    {
        try {
            $banco = Banco::findOrFail($id);
            $field = $request->input('field');
            $value = $request->input('value');
            
            // Validar el campo
            $allowedFields = ['nombre', 'codigo', 'swift', 'direccion', 
                            'telefono', 'email', 'sitio_web', 'activo'];
            
            if (!in_array($field, $allowedFields)) {
                return response()->json(['success' => false, 'message' => 'Campo no permitido'], 403);
            }
            
            // Validación específica por campo
            if ($field === 'activo') {
                $value = $value === 'true' || $value === '1' || $value === true;
            }
            
            if ($field === 'email' && $value) {
                if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    return response()->json(['success' => false, 'message' => 'Email inválido'], 400);
                }
            }
            
            // Actualizar el campo
            $banco->$field = $value;
            $banco->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Campo actualizado exitosamente',
                'display_value' => $value,
                'value' => $value
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar: ' . $e->getMessage()
            ], 500);
        }
    }
}
