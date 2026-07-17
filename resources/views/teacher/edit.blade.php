@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8 max-w-lg">
    <div class="bg-white rounded-lg border border-gray-200 shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-6 text-center">Editar Instructor</h2>
       >
        <form action="{{ route('teacher.update', $teacher->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Campo: Nombre Completo -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nombre Completo:</label>
                <input type="text" name="name" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm p-2 border" value="{{ old('name', $teacher->name) }}" required>
            </div>

            <!-- Campo: Correo Electrónico -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Correo Electrónico:</label>
                <input type="email" name="email" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm p-2 border" value="{{ old('email', $teacher->email) }}" required>
            </div>

            <!-- Campo: Área -->
            <div>
                <label for="area_id" class="block text-sm font-semibold text-gray-700 mb-1">Área:</label>
                <select name="area_id" id="area_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm p-2 border">
                    <option value="">Seleccione un área</option>
                    @foreach ($areas as $area)
                        <option value="{{ $area->id }}" {{ old('area_id', $teacher->area_id) == $area->id ? 'selected' : '' }}>
                            {{ $area->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Campo: Centro de Formación -->
            <div>
                <label for="training_center_id" class="block text-sm font-semibold text-gray-700 mb-1">Centro de Formación:</label>
                <select name="training_center_id" id="training_center_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm p-2 border">
                    <option value="">Seleccione un centro</option>
                    @foreach ($training_centers as $center)
                        <option value="{{ $center->id }}" {{ old('training_center_id', $teacher->training_center_id) == $center->id ? 'selected' : '' }}>
                            {{ $center->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Botones de Acción -->
            <div class="flex gap-3 pt-2">
                <button type="submit" class="flex-grow bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded shadow transition duration-150 text-sm">
                    Guardar Cambios
                </button>
                <a href="{{ route('teacher.index') }}" class="w-24 bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2 px-4 rounded shadow transition duration-150 text-sm text-center">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
@endsection