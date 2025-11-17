<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Laravel School')</title>
</head>
<body>
    <nav>
        <a href="{{ route('groups.index') }}">Список групп</a>
    </nav>

    <hr>

    @yield('content')
</body>
</html>
