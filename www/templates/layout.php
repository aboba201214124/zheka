<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="/css/index.css">
    <title>Document</title>
</head>
<body>
<header>
    <img src="https://img.freepik.com/premium-vector/building-logo-vector-illustration-designreal-estate-logo-template-logo-symbol-icon_9999-19674.jpg"
         height="40">
    <ul class="nav nav-tabs">
        <li class="nav-item">
            <a href="/" class="nav-link">Главная</a>
        </li>
        <li class="nav-item">
            <a href="/complex" class="nav-link">ЖК</a>
        </li>
        <li class="nav-item">
            <a href="/builds" class="nav-link">Строения</a>
        </li>
        <li class="nav-item">
            <a href="/apartments" class="nav-link">Квартиры</a>
        </li>

    </ul>
    <div class="nav">
        <?php if (empty($_SESSION['user_id'])): ?>
        <div class="nav-item">
            <a href="/register" class="nav-link">Регистрация</a>

        </div>
        <div class="nav-item">
            <a href="/login" class="nav-link">Авторизация</a>
        </div>
        <?php else: ?>
        <div class="nav-item">
            <a href="/logout" class="nav-link">Выход</a>
        </div>
        <?php endif; ?>
    </div>
</header>
<main>
    <?= $content ?>
</main>
</body>
</html>
