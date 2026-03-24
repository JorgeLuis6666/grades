<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    // Mostrar todas las materias
    public function index()
    {
        $subjects = Subject::all();
        return view('subjects.index', compact('subjects'));
    }

    // Guardar una nueva materia
    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        Subject::create($request->all());
        return redirect()->back()->with('success', 'Materia creada.');
    }

    // Mostrar una materia y sus calificaciones (Punto clave de la tarea)
    public function show(Subject $subject)
    {
        // Cargamos las actividades que pertenecen a esta materia
        $activities = $subject->activities; 
        return view('subjects.show', compact('subject', 'activities'));
    }

    // Eliminar materia
    public function destroy(Subject $subject)
    {
        $subject->delete();
        return redirect()->route('subjects.index');
    }
}