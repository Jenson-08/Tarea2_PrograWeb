@extends('layout')

@section('content')
<h1>Autores</h1>

<a href="{{ route('autores.create') }}" class="btn btn-primary">+ Nuevo Autor</a>

@foreach($autores as $autor)
<div class="card">
    <strong>{{ $autor->nombre }}</strong><br>

    <a href="{{ route('autores.edit', $autor->id) }}" class="btn btn-edit">Editar</a>
</div>
@endforeach

@endsection