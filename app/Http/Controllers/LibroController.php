<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Libro;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $libros = Libro::with('author')->orderBy('id', 'desc')->paginate(20);
        return view('libros.index', compact('libros'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $autores = Author::select('nombre', 'apellidos', 'id')->orderBy('nombre')->get();
        return view('libros.nuevo', compact('autores'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate(self::misValidaciones());
        Libro::create($request->all());
        return redirect(route('libros.index'))->with('mensaje', 'Libro creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Libro $libro)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Libro $libro)
    {
        //
        $autores = Author::select('nombre', 'apellidos', 'id')->orderBy('nombre')->get();
        return view('libros.editar', compact('libro', 'autores'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Libro $libro)
    {
        //
        $request->validate(self::misValidaciones());
        $libro->update($request->all());

        return redirect(route('libros.index'))->with('mensaje', 'Libro editado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Libro $libro)
    {
        //
        $libro->delete();
        return redirect(route('libros.index'))->with('mensaje', 'Libro eliminado correctamente.');
    }

    private static function misValidaciones(): array
    {
        return [
            'titulo' => ['required', 'string', 'min:3', 'max:50'],
            'descripcion' => ['required', 'string', 'min:10', 'max:400'],
            'editorial' => ['required', 'string', 'in:Editorial 1,Editorial 2,Editorial 3'],
            'valoraciones' => ['required', 'string', 'in:Bueno,Regular,Malo'],
            'author_id' => ['required', 'int', 'exists:authors,id']
        ];
    }
}