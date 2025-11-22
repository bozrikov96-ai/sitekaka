<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style/auth.css">
</head>

<body>
    <div class="auth-container">
        <form action="app/do_login.php" method="POST">
            <h1>Авторизация</h1>
            <div class="home">
                <a href="index.php">
                    <!-- <img src="" alt=""> -->
                    <a href="reg.php">Регистрация</a>
                </a>
            </div>
            <div class="form-item">
                <span>Логин</span>
                <input type="text" name="login">
                <?php if ($_SESSION['uid']): ?>
                    <!-- <h1> Вы авторизованны</h1> -->
                    <?php else:?>
                        <a href=""></a>
                <?php endif; ?>
            </div>
            <div class="form-item">
                <span>Пароль</span>
                <input type="password" name="password">

            </div>
            <input type="submit" value="Войти">
        </form>
    </div>
</body>

</html>