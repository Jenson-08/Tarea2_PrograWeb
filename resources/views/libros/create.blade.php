@extends('layout')

@section('content')
<form method="POST" action="{{ route('libros.store') }}">
@csrf

<input name="titulo" placeholder="Titulo">

<select name="autor_id">
@foreach($autores as $autor)
<option value="{{ $autor->id }}">{{ $autor->nombre }}</option>
@endforeach
</select>

<select name="editorial_id">
@foreach($editoriales as $editorial)
<option value="{{ $editorial->id }}">{{ $editorial->nombre }}</option>
@endforeach
</select>

<button>Guardar</button>
</form>
@endsection