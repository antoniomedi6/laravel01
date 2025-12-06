@extends('plantillas.base')
@section('titulo')
    Editar Libro
@endsection
@section('cabecera')
    Editar Libro
@endsection
@section('contenido')
    <div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow">
        <form method="POST" action="{{ route('libros.update', $libro) }}" class="space-y-6">
            @csrf
            @method('PUT')
            <!-- Título -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1" for="titulo">Título</label>
                <input type="text" name="titulo" id="titulo" value="{{ old('titulo', $libro->titulo) }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
                <x-pintar-errores nombreError="titulo" />
            </div>

            <!-- Descripción -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1" for="descripcion">Descripción</label>
                <textarea name="descripcion" id="descripcion"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 h-28 resize-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('descripcion', $libro->descripcion) }}</textarea>
                <x-pintar-errores nombreError="descripcion" />
            </div>

            <!-- Editorial (radio buttons) -->
            <div>
                <span class="block text-sm font-medium text-gray-700 mb-1">Editorial</span>
                <div class="space-y-2">
                    <label class="flex items-center gap-2">
                        <input type="radio" name="editorial" value="Editorial 1" class="text-blue-500"
                            @checked(old('editorial', $libro->editorial) == 'Editorial 1') />
                        <span>Editorial 1</span>
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="radio" name="editorial" value="Editorial 2" class="text-blue-500"
                            @checked(old('editorial', $libro->editorial) == 'Editorial 2') />
                        <span>Editorial 2</span>
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="radio" name="editorial" value="Editorial 3" class="text-blue-500"
                            @checked(old('editorial', $libro->editorial) == 'Editorial 3') />
                        <span>Editorial 3</span>
                    </label>
                </div>
                <x-pintar-errores nombreError="editorial" />
            </div>

            <!-- Valoración (select) -->
            <div>
                <span class="block text-sm font-medium text-gray-700 mb-1">Valoracion</span>
                <div class="flex flex-row">
                    <label class="flex items-center gap-1 mr-2">
                        <input type="radio" name="valoraciones" value="Bueno" class="text-blue-500"
                            @checked(old('valoraciones', $libro->valoraciones) == 'Bueno') />
                        <span>Bueno</span>
                    </label>
                    <label class="flex items-center gap-1 mr-2">
                        <input type="radio" name="valoraciones" value="Regular" class="text-blue-500"
                            @checked(old('valoraciones', $libro->valoraciones) == 'Regular') />
                        <span>Regular</span>
                    </label>
                    <label class="flex items-center gap-1 mr-2">
                        <input type="radio" name="valoraciones" value="Malo" class="text-blue-500"
                            @checked(old('valoraciones', $libro->valoraciones) == 'Malo') />
                        <span>Malo</span>
                    </label>
                </div>
                <x-pintar-errores nombreError="editorial" />
            </div>

            <!-- Autor (select) -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1" for="author_id">Autor</label>
                <select name="author_id" id="autor"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Selecciona un autor</option>
                    @foreach ($autores as $autor)
                        <option value="{{ $autor->id }}" @selected(old('author_id', $libro->author_id) == $autor->id)>
                            {{ $autor->nombre . ' ' . $autor->apellidos }}</option>
                    @endforeach
                </select>
                <x-pintar-errores nombreError="author_id" />
            </div>

            <!-- Botón -->
            <div class="w-full flex flex-row-reverse">
                <a href="{{ route('libros.index') }}"
                    class="p-2 bg-red-500 hover:bg-red-700 rounded-lg text-white font-bold">
                    <i class="fas fa-cancel mr-2"></i>Cancelar
                </a>
                <button type="submit"
                    class="bg-blue-600 text-white p-2 rounded-lg font-semibold hover:bg-blue-700 transition mr-2">
                    Guardar libro
                </button>
            </div>
        </form>
    </div>
@endsection
