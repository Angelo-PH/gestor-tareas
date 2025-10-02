@extends('layouts.app')

@section('title', 'Nueva Tarea')

@section('content')
<div class="card">
    <div class="card-header">Nueva Tarea</div>
    <div class="card-body">
        <form action="{{ route('tareas.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Título</label>
                <input type="text" name="titulo" class="form-control" value="{{ old('titulo') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Descripción</label>
                <textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion') }}</textarea>
            </div>
            <button class="btn btn-primary">Guardar</button>
            <a href="{{ route('tareas.index') }}" class="btn btn-secondary">Volver</a>
        </form>
    </div>
</div>
@endsection