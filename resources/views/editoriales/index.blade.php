@extends('layout')

@section('content')
<h1>Editoriales</h1>

<a href="{{ route('editoriales.create') }}" class="btn btn-primary">+ Nueva Editorial</a>

@foreach($editoriales as $editorial)
<div class="card">
    <strong>{{ $editorial->nombre }}</strong><br>

    <a href="{{ route('editoriales.edit', $editorial->id) }}" class="btn btn-edit">Editar</a>
</div>
@endforeach

@endsection