@extends('layouts.app')

@section('content')
<div class="container mt-5 mb-5">
    <div class="card shadow border-0">
        <div class="card-header bg-dark text-white py-3">
            <h5 class="mb-0 fw-bold">Editar Aprendiz</h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('apprentices.update', $apprentice->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nombre Completo:</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $apprentice->name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Correo Electrónico:</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $apprentice->email) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Número de Celular:</label>
                    <input type="number" name="cell_number" class="form-control" value="{{ old('cell_number', $apprentice->cell_number) }}" required>
                </div>

                <div class="mb-3">
                    <label for="course_id" class="form-label fw-semibold">Curso (Ficha):</label>
                    <select name="course_id" id="course_id" class="form-select" required>
                        <option value="">Seleccione un curso</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}" {{ $apprentice->course_id == $course->id ? 'selected' : '' }}>
                                {{ $course->course_number }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label for="computer_id" class="form-label fw-semibold">Computador Asignado:</label>
                    <select name="computer_id" id="computer_id" class="form-select" required>
                        <option value="">Seleccione un computador</option>
                        @foreach ($computers as $computer)
                            <option value="{{ $computer->id }}" {{ $apprentice->computer_id == $computer->id ? 'selected' : '' }}>
                                {{ $computer->number }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success flex-grow-1 fw-bold">Guardar Cambios</button>
                    <a href="{{ route('apprentices.index') }}" class="btn btn-secondary px-4">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection