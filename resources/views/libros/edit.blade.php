@extends('layout')
@section('content')
<form method="POST" action="{{ route('libros.update',$libro->id) }}">
@csrf
@method('PUT')
<input name="titulo" value="{{ $libro->titulo }}">
<button>Actualizar</button>
</form>
@endsection
