<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo')</title>

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">

    <style>
        .brand-logo { margin-left: 15px; }
        table img { max-width: 90px; max-height: 60px; object-fit: cover; }
        main { margin-top: 30px; }
    </style>
</head>
<body>
    <nav>
        <div class="nav-wrapper deep-orange">
            <a href="{{ route('admin.cursos') }}" class="brand-logo">Projeto Cursos</a>
            <a href="#" data-target="menu-mobile" class="sidenav-trigger">
                <i class="material-icons">menu</i>
            </a>
            <ul class="right hide-on-med-and-down">
                <li><a href="{{ route('admin.cursos') }}">Cursos</a></li>
                <li><a href="{{ route('admin.cursos.adicionar') }}">Adicionar</a></li>
            </ul>
        </div>
    </nav>

    <ul class="sidenav" id="menu-mobile">
        <li><a href="{{ route('admin.cursos') }}">Cursos</a></li>
        <li><a href="{{ route('admin.cursos.adicionar') }}">Adicionar</a></li>
    </ul>

    <main>
