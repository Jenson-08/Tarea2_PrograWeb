<!DOCTYPE html>
<html>
<head>
    <title>Biblioteca</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

<nav>
    <a href="{{ route('libros.index') }}">Libros</a>
    <a href="{{ route('autores.index') }}">Autores</a>
    <a href="{{ route('editoriales.index') }}">Editoriales</a>
</nav>

<div class="container">
    @yield('content')
</div>

</body>
</html>