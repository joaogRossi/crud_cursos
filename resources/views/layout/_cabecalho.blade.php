<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>@yield('titulo')</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f4f6f9;
            margin:0;
            padding:30px;
        }

        .container{
            max-width:1100px;
            margin:auto;
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            box-sizing: border-box;
        }

        h3.center{
            text-align:center;
            margin-top: 0;
            margin-bottom:30px;
            color: #1e293b;
            font-size: 28px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th, td{
            border:1px solid #ddd;
            padding:12px 10px;
            text-align:left;
        }

        th{
            background:#2563eb;
            color:white;
        }

        tr:nth-child(even){
            background:#f9fafb;
        }

        img{
            width:60px;
            height:60px;
            object-fit:cover;
            border-radius:6px;
        }

        .row{
            margin-top:25px;
        }

        .btn{
            padding:10px 20px;
            text-decoration:none;
            border-radius:6px;
            color:white;
            display:inline-block;
            border:none;
            cursor:pointer;
            font-size:14px;
            font-weight: bold;
            transition: background 0.2s, opacity 0.2s;
        }

        .add{ background:#2563eb; }
        .edit{ background:#f59e0b; }
        .delete{ background:#ef4444; }
        .deep-orange{ background:#ff5722; }
        .blue{ background:#2563eb; }
        .red{ background:#ef4444; }

        .btn:hover{
            opacity:0.9;
        }

        .acoes a{
            margin-right:5px;
        }

        .menu {
            max-width:1100px;
            margin:0 auto 20px auto;
            background:#2563eb;
            padding:15px 25px;
            border-radius:10px;
            box-sizing:border-box;
        }

        .menu a {
            color:white;
            text-decoration:none;
            font-weight:bold;
            margin-right:20px;
        }

        .menu a:hover {
            text-decoration:underline;
        }

        .input-field {
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
        }

        .input-field input[type="text"],
        .input-field select {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 15px;
            outline: none;
            background: #fff;
            color: #334155;
            box-sizing: border-box;
            width: 100%;
        }

        .file-field.input-field {
            border: 1px solid #ddd;
            padding: 12px;
            border-radius: 6px;
            background: #f9fafb;
            flex-direction: row;
            align-items: center;
            gap: 15px;
            box-sizing: border-box;
        }

        .file-field .btn {
            margin: 0;
            white-space: nowrap;
            position: relative;
            overflow: hidden;
        }

        .file-field input[type="file"] {
            position: absolute;
            top: 0;
            right: 0;
            font-size: 20px;
            cursor: pointer;
            opacity: 0;
        }

        .file-path-wrapper {
            flex-grow: 1;
        }

        .file-path-wrapper input[type="text"] {
            margin: 0 !important;
        }
    </style>
</head>
<body>

<nav class="menu">
    <a href="/">Home</a>
    <a href="{{ route('admin.cursos') }}">Cursos</a>
    <a href="{{ route('admin.alunos') }}">Alunos</a>
</nav>