<?php
session_start()
    ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <div class="auth-container">
        <form action="app/do_reg.php" method="POST">
            <h1>Регистрация</h1>
            <div class="home">
                <a href="index.php">
                    <img src="" alt="">
                </a>
            </div>
            <div class="form-item">
                <span>Логин</span>
                <input type="text" name="login" required>
            </div>
            <div class="form-item">
                <span>Пароль</span>
                <input type="password" name="password" required>
            </div>
            <span>Емайл</span>
            <input type="mail" name="mail" required>
    </div>
    <input type="submit" value="Войти">
    <div class="form-item"></div>
    </form>
    </div>
</body>

</html>