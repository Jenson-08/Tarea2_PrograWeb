<?php
namespace App\Http\Controllers;

use App\Models\Autor;
use Illuminate\Http\Request;

class AutorController extends Controller
{
    public function index()
    {
        return view('autores.index', [
            'autores' => Autor::all()
        ]);
    }

    public function create()
    {
        return view('autores.create');
    }

    public function store(Request $request)
    {
        Autor::create($request->all());
        return redirect()->route('autores.index');
    }

    public function edit($id)
    {
        return view('autores.edit', [
            'autor' => Autor::findOrFail($id)
        ]);
    }

    public function update(Request $request, $id)
    {
        Autor::findOrFail($id)->update($request->all());
        return redirect()->route('autores.index');
    }
}
