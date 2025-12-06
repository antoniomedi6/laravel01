<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $autores = Author::orderBy('id', 'desc')->paginate(10);
        return view('authors.index', compact('autores'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('authors.nuevo');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate(self::validaciones());
        Author::create($request->all());

        return redirect()->route('authors.index')->with('mensaje', 'Autor creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Author $author)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Author $author)
    {
        //
        return view('authors.editar', compact('author'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Author $author)
    {
        //
        $request->validate(self::validaciones());
        $author->update($request->all());

        return redirect()->route('authors.index')->with('mensaje', 'Autor editado correctamente.');


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Author $author)
    {
        //
        $author->delete();

        return redirect()->route('authors.index')->with('mensaje', 'Autor eliminado correctamente.');
    }

    private static function validaciones(?int $id = null): array
    {
        return [
            'nombre' => ['required', 'string', 'min:3', 'max:30'],
            'apellidos' => ['required', 'string', 'min:6', 'max:60'],
            'pais' => ['required', 'string', 'min:3', 'max:100']
        ];
    }
}