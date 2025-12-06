@extends('plantillas.base')
@section('titulo')
    Inicio Libros
@endsection
@section('cabecera')
    Lista de Libros
@endsection
@section('contenido')
    <div class="flex flex-row-reverse mb-2">
        <a href="{{ route('libros.create') }}" class="text-white font-bold p-2 bg-green-500 hover:bg-green-700 rounded-xl">
            <i class="fas fa-add"></i>NUEVO
        </a>
    </div>
    <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-md">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Título</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Descripción
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Editorial
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Valoración
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Autor</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($libros as $libro)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $libro->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-800">{{ $libro->titulo }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-800 max-w-xs">
                            <div class="truncate" title="{{ $libro->descripcion }}">
                                {{ $libro->descripcion }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ $libro->editorial }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <span @class([
                                    'ml-2 text-sm font-medium p-1 rounded-lg',
                                    'bg-green-200 text-green-700' => $libro->valoraciones == 'Bueno',
                                    'bg-orange-200 text-orange-700' => $libro->valoraciones == 'Regular',
                                    'bg-red-200 text-red-700' => $libro->valoraciones == 'Malo',
                                ])>{{ $libro->valoraciones }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                {{ $libro->author->nombre . ' ' . $libro->author->apellidos }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <form method="POST" action="{{ route('libros.destroy', $libro) }}">
                                @csrf
                                @method('DELETE')
                                <a href="{{ route('libros.edit', $libro) }}"
                                    class="text-indigo-600 hover:text-indigo-900 mr-4">
                                    <i class="fas fa-edit mr-1"></i> Editar
                                </a>
                                <button class="text-red-600 hover:text-red-900">
                                    <i class="fas fa-trash-alt mr-1"></i> Borrar
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $libros->links() }}
@endsection
@section('alertas')
    <x-mensaje-alerta />
@endsection
