@extends('plantillas.base')
@section('titulo')
Editar Autores
@endsection
@section('cabecera')
Editar Autor
@endsection
@section('contenido')
<div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow-md">
    
    <form method="POST" action="{{ route('authors.update', $author) }}" class="space-y-4">
        @csrf
        @method('PUT')
        <!-- Campo Nombre -->
        <div>
            <label for="nombre" class="block text-sm font-medium text-gray-700 mb-1">
                Nombre *
            </label>
            <input type="text" 
                   id="nombre" 
                   name="nombre"
                   value="{{ old('nombre', $author->nombre) }}"
                   required
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            <x-pintar-errores nombreError="nombre"/>
        </div>
        
        <!-- Campo Apellidos -->
        <div>
            <label for="apellidos" class="block text-sm font-medium text-gray-700 mb-1">
                Apellidos *
            </label>
            <input type="text" 
                   id="apellidos" 
                   name="apellidos"
                   value="{{ old('apellidos', $author->apellidos) }}"
                   required
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            <x-pintar-errores nombreError="apellidos"/>
        </div>
        
        <!-- Campo País -->
        <div>
            <label for="pais" class="block text-sm font-medium text-gray-700 mb-1">
                País *
            </label>
            <input type="text" 
                   id="pais" 
                   name="pais"
                   value="{{ old('pais', $author->pais) }}"
                   required
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            <x-pintar-errores nombreError="pais"/>
        </div>
        
        <!-- Botones -->
        <div class="pt-4 flex space-x-3">
            <button type="submit"
                    class="flex-1 bg-indigo-600 text-white py-2 px-4 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition">
                <i class="fas fa-save mr-2"></i>Guardar Autor
            </button>
            
            <a href="{{ route('authors.index') }}" 
                    class="flex-1 bg-red-600 text-white py-2 px-4 rounded-md hover:bg-red-800">
                <i class="fas fa-cancel mr-2"></i>Cancelar
            </a>
        </div>
    </form>
</div>
@endsection