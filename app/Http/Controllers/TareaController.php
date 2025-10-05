<?php

namespace App\Http\Controllers;

use App\Models\Tarea;
use App\Models\Propiedad;
use Illuminate\Http\Request;

class TareaController extends Controller
{
    public function index()
    {
        $tareas = Tarea::with('propiedad')->get();

        $estadisticas = [
            'total' => $tareas->count(),
            'pendientes' => $tareas->where('estado', 'pendiente')->count(),
            'en_progreso' => $tareas->where('estado', 'en_progreso')->count(),
            'completadas' => $tareas->where('estado', 'completada')->count(),
            'urgentes' => $tareas->where('prioridad', 'urgente')->count(),
        ];

        return view('tareas.index-gray', compact('tareas', 'estadisticas'));
    }

    public function create()
    {
        $propiedades = Propiedad::all();
        return view('tareas.create-gray', compact('propiedades'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'propiedad_id' => 'nullable|exists:propiedades,id',
            'tipo' => 'required|in:mantenimiento,reparacion,inspeccion,limpieza,administrativo,otro',
            'prioridad' => 'required|in:baja,media,alta,urgente',
            'estado' => 'required|in:pendiente,en_progreso,completada,cancelada',
            'fecha_inicio' => 'nullable|date',
            'fecha_vencimiento' => 'nullable|date|after_or_equal:fecha_inicio',
            'asignado_a' => 'nullable|string|max:255',
            'costo_estimado' => 'nullable|numeric|min:0',
            'costo_real' => 'nullable|numeric|min:0',
            'notas' => 'nullable|string',
        ]);

        Tarea::create($validated);

        return redirect()->route('tareas.index')->with('success', 'Tarea creada exitosamente');
    }

    public function show($id)
    {
        $tarea = Tarea::with('propiedad')->findOrFail($id);
        return view('tareas.show-gray', compact('tarea'));
    }

    public function edit($id)
    {
        $tarea = Tarea::findOrFail($id);
        $propiedades = Propiedad::all();
        return view('tareas.edit-gray', compact('tarea', 'propiedades'));
    }

    public function update(Request $request, $id)
    {
        $tarea = Tarea::findOrFail($id);

        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'propiedad_id' => 'nullable|exists:propiedades,id',
            'tipo' => 'required|in:mantenimiento,reparacion,inspeccion,limpieza,administrativo,otro',
            'prioridad' => 'required|in:baja,media,alta,urgente',
            'estado' => 'required|in:pendiente,en_progreso,completada,cancelada',
            'fecha_inicio' => 'nullable|date',
            'fecha_vencimiento' => 'nullable|date|after_or_equal:fecha_inicio',
            'asignado_a' => 'nullable|string|max:255',
            'costo_estimado' => 'nullable|numeric|min:0',
            'costo_real' => 'nullable|numeric|min:0',
            'notas' => 'nullable|string',
        ]);

        // Si la tarea se marca como completada, registrar la fecha
        if ($validated['estado'] === 'completada' && $tarea->estado !== 'completada') {
            $validated['fecha_completada'] = now();
        }

        $tarea->update($validated);

        return redirect()->route('tareas.index')->with('success', 'Tarea actualizada exitosamente');
    }

    public function destroy($id)
    {
        $tarea = Tarea::findOrFail($id);
        $tarea->delete();

        return redirect()->route('tareas.index')->with('success', 'Tarea eliminada exitosamente');
    }

    public function updateField(Request $request, $id)
    {
        $tarea = Tarea::findOrFail($id);
        $field = $request->input('field');
        $value = $request->input('value');

        $tarea->update([$field => $value]);

        return response()->json(['success' => true, 'message' => 'Campo actualizado exitosamente']);
    }

    public function marcarCompletada($id)
    {
        $tarea = Tarea::findOrFail($id);
        $tarea->update([
            'estado' => 'completada',
            'fecha_completada' => now()
        ]);

        return redirect()->back()->with('success', 'Tarea marcada como completada');
    }
}
