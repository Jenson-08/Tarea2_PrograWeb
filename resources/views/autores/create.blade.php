@extends('layout')

@section('content')
<h1>Nuevo Autor</h1>

<form method="POST" action="{{ route('autores.store') }}">
@csrf

<input type="text" name="nombre" placeholder="Nombre del autor">

<br><br>

<button class="btn btn-primary">Guardar</button>
</form>

@endsection