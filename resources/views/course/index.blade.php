@extends('layouts.app')

@section('content')
{{-- Contenedor principal con espaciado y ancho adaptable --}}
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    {{-- Encabezado: Título y Botón de Acción --}}
    <div class="flex flex-col sm:flex-row justify-between items-center mb-8 gap-4 pb-4 border-b border-gray-200">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-950 tracking-tight">Listado de Profesores</h1>
            <p class="text-gray-600 mt-1">Gestiona y visualiza la información de los docentes registrados.</p>
        </div>
        
        <!-- Botón para ir al formulario de registro (Asegúrate que la ruta exista en web.php) -->
        <a href="{{ route('teacher.registro') }}" class="inline-flex items-center gap-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg shadow-sm transition-all duration-150 ease-in-out hover:shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 text-sm">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Registrar Profesor
        </a>
    </div>

    {{-- Panel de la Tabla: Con sombra, bordes y fondo blanco --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left text-sm text-gray-600">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th scope="col" class="px-6 py-4 font-semibold text-gray-900 uppercase tracking-wider text-xs">ID</th>
                        <th scope="col" class="px-6 py-4 font-semibold text-gray-900 uppercase tracking-wider text-xs">Nombre</th>
                        <th scope="col" class="px-6 py-4 font-semibold text-gray-900 uppercase tracking-wider text-xs">Correo Electrónico</th>
                        <th scope="col" class="px-6 py-4 font-semibold text-gray-900 uppercase tracking-wider text-xs">Área</th>
                        <th scope="col" class="px-6 py-4 font-semibold text-gray-900 uppercase tracking-wider text-xs">Centro de Entrenamiento</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($teachers as $teacher)
                        <tr class="hover:bg-gray-50 transition-colors duration-100">
                            {{-- ID con texto resaltado y color oscuro --}}
                            <td class="px-6 py-4 font-medium text-gray-950 tabular-nums">
                                #{{ $teacher->id }}
                            </td>
                            
                            {{-- Nombre con fuente semibold para mayor énfasis --}}
                            <td class="px-6 py-4 font-semibold text-gray-900">
                                {{ $teacher->name }}
                            </td>
                            
                            {{-- Correo Electrónico en formato normal --}}
                            <td class="px-6 py-4 text-gray-700">
                                {{ $teacher->email }}
                            </td>
                            
                            {{-- Área con un 'badge' azul --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($teacher->area)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700 border border-blue-100">
                                        {{ $teacher->area->name }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600 border border-gray-200">
                                        Sin Área
                                    </span>
                                @endif
                            </td>
                            
                            {{-- Centro con un 'badge' verde --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($teacher->trainingCenter)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700 border border-green-100">
                                        {{ $teacher->trainingCenter->name }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600 border border-gray-200">
                                        Sin Centro
                                   </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        {{-- Estado vacío por si no hay registros --}}
                        <tr>
                            <td colspan="5" class="px-6 py-20 text-center text-gray-500 bg-gray-50">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.2" stroke="currentColor" class="w-16 h-16 mx-auto text-gray-400 mb-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.5841a2.483 2.483 0 0 1-.037-.666l.001-.031m.94-3.198a2.483 2.483 0 0 1 4.682-2.72m0 0c.926.386 1.91.6 2.943.6 1.032 0 2.017-.214 2.943-.6m0 0V12m0 0c0-1.657-1.343-3-3-3s-3 1.343-3 3m-9 8.72a9.094 9.094 0 0 1-3.741-.479 3 3 0 0 1 4.682-2.72m-.94 3.198.001.031c0 .225.012.447.037.666A11.944 11.944 0 0 0 12 21c2.17 0 4.207-.576 5.963-1.5841a2.483 2.483 0 0 0 .037-.666l-.001-.031m-.94-3.198a2.483 2.483 0 0 0-4.682-2.72m0 0c-.926.386-1.91.6-2.943.6-1.032 0-2.017-.214-2.943-.6m0 0V12m0 0c0-1.657 1.343-3 3-3s3 1.343 3 3m-3-7a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                                <p class="text-xl font-semibold text-gray-900 mb-2">Aún no hay profesores registrados</p>
                                <p class="text-gray-600 mb-6">Comienza registrando un nuevo docente en el sistema.</p>
                                <a href="{{ route('teacher.registro') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-5 rounded-lg shadow-sm">
                                   Registar el primero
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