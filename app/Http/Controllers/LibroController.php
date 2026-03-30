<?php
namespace App\Http\Controllers;

use App\Models\Libro;
use App\Models\Autor;
use App\Models\Editorial;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    public function index()
    {
        $libros = Libro::with('autor','editorial')->get();
        return view('libros.index', compact('libros'));
    }

    public function create()
    {
        return view('libros.create', [
            'autores' => Autor::all(),
            'editoriales' => Editorial::all()
        ]);
    }

    public function store(Request $request)
    {
        Libro::create($request->all());
        return redirect()->route('libros.index');
    }

    public function edit($id)
    {
        return view('libros.edit', [
            'libro' => Libro::findOrFail($id),
            'autores' => Autor::all(),
            'editoriales' => Editorial::all()
        ]);
    }

    public function update(Request $request, $id)
    {
        Libro::findOrFail($id)->update($request->all());
        return redirect()->route('libros.index');
    }
}
