@extends('plantillas.base')
@section('titulo')
    Inicio Autores
@endsection
@section('cabecera')
    Lista de Autores
@endsection
@section('contenido')
    <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-md">
        <div class="flex flex-row-reverse mb-2">
            <a href="{{ route('authors.create') }}"
                class="text-white font-bold p-2 bg-green-500 hover:bg-green-700 rounded-xl">
                <i class="fas fa-add"></i>NUEVO
            </a>
        </div>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Nombre</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Apellidos</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">País</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>

            <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($autores as $autor)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $autor->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ $autor->nombre }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ $autor->apellidos }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                {{ $autor->pais }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <form method="POST" action="{{ route('authors.destroy', $autor) }}">
                                @csrf
                                @method('DELETE')
                                <a href="{{ route('authors.edit', $autor) }}"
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
        <div>
            {{ $autores->links() }}
        </div>
    </div>
@endsection
@section('alertas')
    <x-mensaje-alerta />
@endsection
