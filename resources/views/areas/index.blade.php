@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h1 class="mb-4">LISTAR ÁREAS</h1> {{-- Cambiado de PRODUCTOS a ÁREAS para mantener coherencia --}}

        <!-- El botón de creación debe ir fuera de la tabla para no romper la estructura HTML -->
        <div class="mb-3">
            <a href="{{ route('areas.create') }}" class="btn btn-success"> {{-- Cambiado a tu ruta de registro si quieres ir allá, o déjala como areas.create si manejas áreas por separado --}}
                <i class="bi bi-plus-circle"></i> Nueva Área
            </a>
        </div>

        <table id="idProduct" class="table table-striped table-bordered" style="width:100%">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>Acciones</th> {{-- Corregido "Aciones" por "Acciones" --}}
                </tr> {{-- Faltaba cerrar la etiqueta <tr> de la cabecera --}}
            </thead>
            <tbody>
                @foreach ($areas as $area)
                    <tr>
                        <td>{{ $area->id }}</td>
                        <td>{{ $area->name }}</td>
                        <td>
                            <a href="{{ route('areas.show', $area->id) }}" class="btn btn-sm btn-info text-white">
                                Mostrar
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection