<?php
namespace App\Http\Controllers;

use App\Models\Editorial;
use Illuminate\Http\Request;

class EditorialController extends Controller
{
    public function index()
    {
        return view('editoriales.index', [
            'editoriales' => Editorial::all()
        ]);
    }

    public function create()
    {
        return view('editoriales.create');
    }

    public function store(Request $request)
    {
        Editorial::create($request->all());
        return redirect()->route('editoriales.index');
    }

    public function edit($id)
    {
        return view('editoriales.edit', [
            'editorial' => Editorial::findOrFail($id)
        ]);
    }

    public function update(Request $request, $id)
    {
        Editorial::findOrFail($id)->update($request->all());
        return redirect()->route('editoriales.index');
    }
}
