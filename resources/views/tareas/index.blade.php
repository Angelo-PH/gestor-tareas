@extends('layouts.app')
@section('title', 'Mis Tareas')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Mis Tareas</h2>
        <a href="{{ route('tareas.create') }}" class="btn btn-primary">Nueva Tarea</a>
    </div>

    @if($tareas->isEmpty())
        <div class="card">
            <div class="card-body">No tienes tareas aún.</div>
        </div>
    @else
        <div class="card">
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tareas as $t)
                            <tr>
                                <td>{{ $t->titulo }}</td>
                                <td>
                                    <span class="badge {{ $t->estado == 'pendiente' ? 'bg-warning text-dark' : 'bg-success' }}">
                                        {{ ucfirst($t->estado) }}
                                    </span>
                                </td>
                                <td class="d-flex gap-2">
                                    <a href="{{ route('tareas.edit', $t) }}" class="btn btn-sm btn-primary">Editar</a>
                                    <form action="{{ route('tareas.destroy', $t) }}" method="POST"
                                        onsubmit="return confirm('¿Eliminar esta tarea?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection