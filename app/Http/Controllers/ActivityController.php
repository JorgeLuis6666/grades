<?php

namespace App\Http\Controllers;

use App\Models\Activity; // Importante: Importamos el modelo
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    // 1. Guardar una nueva calificación (Tarea, Examen, etc.)
    public function store(Request $request)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'type' => 'required|string',
            'grade' => 'required|numeric|min:0|max:100',
            'date' => 'required|date',
        ]);

        Activity::create($request->all());

        return redirect()->back()->with('success', 'Calificación guardada correctamente.');
    }

    // 2. Mostrar el formulario para editar una calificación
    public function edit(Activity $activity)
    {
        return view('activities.edit', compact('activity'));
    }

    // 3. Actualizar la calificación en la base de datos
    public function update(Request $request, Activity $activity)
    {
        $request->validate([
            'type' => 'required',
            'grade' => 'required|numeric|min:0|max:100',
            'date' => 'required|date',
        ]);

        $activity->update($request->all());

        // Redirigimos a la materia a la que pertenece la actividad
        return redirect()->route('subjects.show', $activity->subject_id)
                         ->with('success', 'Calificación actualizada.');
    }

    // 4. Eliminar una calificación
    public function destroy(Activity $activity)
    {
        $subject_id = $activity->subject_id;
        $activity->delete();

        return redirect()->route('subjects.show', $subject_id)
                         ->with('success', 'Calificación eliminada.');
    }
}