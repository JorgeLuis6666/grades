<a href="{{ route('subjects.index') }}">← Volver a materias</a>
<h1>Calificaciones de: {{ $subject->name }}</h1>

<h3>Nueva Calificación</h3>
<form action="{{ route('activities.store') }}" method="POST">
    @csrf
    <input type="hidden" name="subject_id" value="{{ $subject->id }}">
    <input type="text" name="type" placeholder="Ej: Tarea 1, Examen" required>
    <input type="number" name="grade" step="0.1" placeholder="Calificación" required>
    <input type="date" name="date" required>
    <input type="text" name="note" placeholder="Nota (opcional)">
    <button type="submit">Guardar</button>
</form>

<hr>

<table border="1">
    <thead>
        <tr>
            <th>Tipo</th>
            <th>Calificación</th>
            <th>Fecha</th>
            <th>Nota</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($activities as $activity)
        <tr>
            <td>{{ $activity->type }}</td>
            <td>{{ $activity->grade }}</td>
            <td>{{ $activity->date }}</td>
            <td>{{ $activity->note }}</td>
            <td>
                <form action="{{ route('activities.destroy', $activity->id) }}" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit">Borrar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>