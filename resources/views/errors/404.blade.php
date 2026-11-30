<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>404 Страница не найдена</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/404.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">
</head>
<body>
    <div class="error-wrapper">
        <div class="error-content">
            <h2>404</h2>
            <h3>К сожалению страница не найдена</h3>
            <p>Возможно страница удалена или перенесена в другое место</p>
            <a href="{{ url('/') }}" class="login-submit">Вернуться на главную</a>
        </div>
    </div>
</body>
</html>
