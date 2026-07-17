@extends('layouts.app')

@section('content')
<div class="container mt-5 mb-5">
    <div class="card shadow border-0">
        <div class="card-header bg-dark text-white py-3">
            <h5 class="mb-0 fw-bold">Editar Profesor</h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('teachers.update', $teacher->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nombre:</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $teacher->name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Correo Electrónico:</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $teacher->email) }}" required>
                </div>

                <div class="mb-3">
                    <label for="area_id" class="form-label fw-semibold">Área:</label>
                    <select name="area_id" id="area_id" class="form-select" required>
                        <option value="">Seleccione un área</option>
                        @foreach ($areas as $area)
                            <option value="{{ $area->id }}" {{ $teacher->area_id == $area->id ? 'selected' : '' }}>
                                {{ $area->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label for="training_center_id" class="form-label fw-semibold">Centro de Entrenamiento:</label>
                    <select name="training_center_id" id="training_center_id" class="form-select" required>
                        <option value="">Seleccione un centro</option>
                        @foreach ($trainingCenters as $center)
                            <option value="{{ $center->id }}" {{ $teacher->training_center_id == $center->id ? 'selected' : '' }}>
                                {{ $center->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success flex-grow-1 fw-bold">Actualizar Datos</button>
                    <a href="{{ route('teachers.index') }}" class="btn btn-secondary px-4">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection