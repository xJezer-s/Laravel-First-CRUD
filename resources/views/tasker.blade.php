@extends('template')

@section('content')
<h1>Tasker</h1>

<form action="{{ route('tasks.store') }}" method="POST">
    @csrf
    <input type="text" name="title" placeholder="Nueva tarea">
    <button type="submit">Agregar</button>
</form>

<hr>

@if ($tasks->isEmpty())
    <p>No hay tareas registradas.</p>
@else
    <ul>
        @foreach ($tasks as $task)
            <li>
                {{ $task->title }}

                <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Eliminar</button>
                </form>
            </li>
        @endforeach
    </ul>
@endif
@endsection
