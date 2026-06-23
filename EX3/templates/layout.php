<?php
// templates/layout.php
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Библиотека</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Библиотека</h1>
            <nav>
                <?php if (isset($session) && $session->get('user_id')) : ?>
                    <span class="user-name">Привет, <?= htmlspecialchars($session->get('username') ?? 'Пользователь') ?>!</span>
                    <a href="/book/add" class="add-btn">Добавить книгу</a>
                    <a href="/logout" class="logout-btn">Выйти</a>
                <?php else : ?>
                    <a href="/login" class="login-btn">Войти</a>
                <?php endif; ?>
            </nav>
        </header>
        <main>
            <?php $content(); ?>
        </main>
    </div>
</body>
</html>