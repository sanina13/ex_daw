<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name'))</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; min-height: 100vh; display: flex; flex-direction: column; }
        header { background: #e5e5e5; color: #000; padding: 16px 24px; font-size: 1.2rem; }
        main { flex: 1; padding: 24px; }
        footer { background: #999; color: #000; padding: 12px 24px; text-align: center; }
        table { border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #999; padding: 6px 12px; text-align: left; }
        form.inline { display: inline; }
    </style>
</head>
<body>
    <header>Sistema de Gestão de Avaliações</header>

    <main>
        @yield('content')
    </main>

    <footer>AS © 2020 ESTIG / IPBeja all rights reserved</footer>
</body>
</html>