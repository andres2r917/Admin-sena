@extends('layouts.app')

@section('content')

<div class="card shadow mb-5"> 
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-bold">Lista de Aprendices</h5>
        <a href="{{ route('Aprendice.registro') }}" class="btn btn-primary btn-sm fw-bold">
            Nuevo Aprendiz
        </a>
    </div>

    <!-- Cuerpo de la tarjeta con la tabla adaptada a Bootstrap -->
    <div class="card-body p-0 table-responsive">
        <table class="table table-striped table-hover mb-0 align-middle">
            <thead class="table-dark">
                <tr>
                    <th scope="col" class="ps-4">ID</th>
                    <th scope="col">Nombre</th>
                    <th scope="col">Email</th>
                    <th scope="col">Celular</th>
                    <th scope="col">Curso (Ficha)</th>
                    <th scope="col" class="pe-4">Computador Asignado</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($apprentices as $apprentice)
                    <tr>
                        <td class="ps-4 fw-bold text-secondary">#{{ $apprentice->id }}</td>
                        <td class="fw-semibold">{{ $apprentice->name }}</td>
                        <td>{{ $apprentice->email }}</td>
                        <td class="tabular-nums">{{ $apprentice->cell_number }}</td>
                        <td>
                            <span class="badge bg-secondary text-wrap">
                                {{ $apprentice->course->course_number ?? 'Sin Ficha' }}
                            </span>
                        </td>
                        <td class="pe-4">
                            <span class="badge bg-success">
                                {{ $apprentice->computer->number ?? 'Sin Computador' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-people fs-1 d-block mb-3 text-secondary"></i>
                            <h6 class="fw-bold">No hay aprendices registrados todavía</h6>
                            <a href="{{ route('Aprendice.registro') }}" class="btn btn-sm btn-outline-primary mt-2">
                                Registrar el primero
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection