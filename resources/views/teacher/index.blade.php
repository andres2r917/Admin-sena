@extends('layouts.app')

@section('content')
<div class="container mt-4 mb-5">
    <!-- Mensaje de Éxito -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow"> 
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 fw-bold">Listado de Profesores</h5>
            <!-- Botón para ir al formulario de registro -->
            <a href="{{ route('teacher.registro') }}" class="btn btn-primary btn-sm fw-bold">
                Registrar Profesor
            </a>
        </div>

        <!-- Cuerpo de la tarjeta con la tabla en Bootstrap -->
        <div class="card-body p-0 table-responsive">
            <table class="table table-striped table-hover mb-0 align-middle text-sm">
                <thead class="table-dark">
                    <tr>
                        <th scope="col" class="ps-4" style="width: 80px;">ID</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Correo Electrónico</th>
                        <th scope="col">Área</th>
                        <th scope="col">Centro de Entrenamiento</th>
                        <th scope="col" class="text-center pe-4" style="width: 220px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($teachers as $teacher)
                        <tr>
                            <td class="ps-4 fw-bold text-secondary">#{{ $teacher->id }}</td>
                            <td class="fw-semibold text-dark">{{ $teacher->name }}</td>
                            <td>{{ $teacher->email }}</td>
                            <td>
                                <span class="badge bg-primary text-wrap">
                                    {{ $teacher->area->name ?? 'Sin Área' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-success text-wrap">
                                    {{ $teacher->trainingCenter->name ?? 'Sin Centro' }}
                                </span>
                            </td>
                            <td class="pe-4">
                                <!-- Botones de acción alineados -->
                                <div class="d-flex justify-content-center gap-2">
                                    <!-- Botón Editar -->
                                    <a href="{{ route('teacher.edit', $teacher->id) }}" class="btn btn-sm btn-warning fw-bold d-flex align-items-center">
                                        Editar
                                    </a>

                                    <!-- Botón Eliminar -->
                                    <form action="{{ route('teacher.destroy', $teacher->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar a este profesor?');" class="m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger fw-bold">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <h6 class="fw-bold">No hay profesores registrados todavía.</h6>
                                <a href="{{ route('teacher.registro') }}" class="btn btn-sm btn-outline-primary mt-2">
                                    Registrar el primero
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection