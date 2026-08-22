<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <style>
        body {
            background-color: #f5f5f5;
        }
        .login-container {
            width: 400px;
            margin: 100px auto;
            padding: 40px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.15);
            text-align: center;
        }
        .btn-google {
            background-color: #4285F4;
            width: 100%;
            margin-top: 20px;
        }
        .btn-google:hover {
            background-color: #3367D6;
        }
    </style>
</head>
<body>
<div class="login-container">
    <h4>Login</h4>
    <p>Entre com sua conta Google para continuar.</p>
    @if (session('error'))
        <div class="red-text">
            {{ session('error') }}
        </div>
    @endif
    <a href="{{ route('auth.google') }}" class="btn btn-google">Entrar com o Google</a>
</div>
</body>
</html>