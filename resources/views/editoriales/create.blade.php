@extends('layout')

@section('content')
<h1>Nueva Editorial</h1>

<form method="POST" action="{{ route('editoriales.store') }}">
@csrf

<input type="text" name="nombre" placeholder="Nombre de la editorial">

<br><br>

<button class="btn btn-primary">Guardar</button>
</form>

@endsection