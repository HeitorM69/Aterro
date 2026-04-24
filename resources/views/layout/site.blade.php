<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aterro Sanitário</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    
    @include('layout.cabecalho')

    <main class="container">
        @yield('conteudo')
    </main>

    @include('layout.rodape')

</body>
</html>
