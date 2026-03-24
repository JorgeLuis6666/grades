<h1>Mis Materias</h1>

<form action="{{ route('subjects.store') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Nombre de la materia" required>
    <button type="submit">Agregar Materia</button>
</form>

<hr>

<ul>
    @foreach($subjects as $subject)
        <li>
            {{ $subject->name }} 
            <a href="{{ route('subjects.show', $subject->id) }}">[Ver Calificaciones]</a>
            <form action="{{ route('subjects.destroy', $subject->id) }}" method="POST" style="display:inline">
                @csrf @method('DELETE')
                <button type="submit">Eliminar</button>
            </form>
        </li>
    @endforeach
</ul>