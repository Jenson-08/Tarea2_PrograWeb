@extends('layout')

@section('content')
<h1>Editar Editorial</h1>

<form method="POST" action="{{ route('editoriales.update', $editorial->id) }}">
@csrf
@method('PUT')

<input type="text" name="nombre" value="{{ $editorial->nombre }}">

<br><br>

<button class="btn btn-primary">Actualizar</button>
</form>

@endsection