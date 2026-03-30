@extends('layout')

@section('content')
<h1>Libros</h1>

<a href="{{ route('libros.create') }}" class="btn btn-primary">+ Nuevo Libro</a>

@foreach($libros as $libro)
<div class="card">
    <strong>{{ $libro->titulo }}</strong><br>
    Autor: {{ $libro->autor->nombre }}<br>
    Editorial: {{ $libro->editorial->nombre }}<br>

    <a href="{{ route('libros.edit', $libro->id) }}" class="btn btn-edit">Editar</a>
</div>
@endforeach

@endsection