@extends('layout')

@section('content')
<h1>Editar Autor</h1>

<form method="POST" action="{{ route('autores.update', $autor->id) }}">
@csrf
@method('PUT')

<input type="text" name="nombre" value="{{ $autor->nombre }}">

<br><br>

<button class="btn btn-primary">Actualizar</button>
</form>

@endsection