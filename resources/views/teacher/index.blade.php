@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Listado de Profesores</h1>
        
        <!-- Botón para ir al formulario de registro (Ruta corregida a 'teacher.registro') -->
        <a href="{{ route('teacher.registro') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded shadow">
            Registrar Profesor
        </a>
    </div>

    <!-- Contenedor de la Tabla -->
    <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-md">
        <table class="w-full border-collapse bg-white text-left text-sm text-gray-500">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-4 font-medium text-gray-900">ID</th>
                    <th scope="col" class="px-6 py-4 font-medium text-gray-900">Nombre</th>
                    <th scope="col" class="px-6 py-4 font-medium text-gray-900">Correo Electrónico</th>
                    <th scope="col" class="px-6 py-4 font-medium text-gray-900">Área</th>
                    <th scope="col" class="px-6 py-4 font-medium text-gray-900">Centro de Entrenamiento</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 border-t border-gray-100">
                @forelse ($teachers as $teacher)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-bold text-gray-900">{{ $teacher->id }}</td>
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $teacher->name }}</td>
                        <td class="px-6 py-4">{{ $teacher->email }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-1 rounded-full bg-blue-50 px-2 py-1 text-xs font-semibold text-blue-600">
                                {{ $teacher->area->name ?? 'Sin Área' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-1 rounded-full bg-green-50 px-2 py-1 text-xs font-semibold text-green-600">
                                {{ $teacher->trainingCenter->name ?? 'Sin Centro' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-400">
                            No hay profesores registrados todavía.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection