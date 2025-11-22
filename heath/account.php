<?php
session_start();
require_once "app/function.php";
$user = getCurrentUser($_SESSION['uid']);
// echo "<pre>";
// var_dump($user);
// echo "</pre>";
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мой профиль</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
            color: #333;
            padding: 40px 20px;
            min-height: 100vh;
        }
        .container {
            max-width: 700px;
            margin: 0 auto;
        }
        .profile-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            margin-bottom: 30px;
        }
        .profile-header {
            background: linear-gradient(120deg, #4b6cb7, #182848);
            color: white;
            padding: 30px 25px;
            text-align: center;
        }
        .profile-header h1 {
            font-size: 28px;
            margin-bottom: 8px;
            font-weight: 600;
        }
        .profile-header p {
            opacity: 0.9;
            font-size: 16px;
        }
        .profile-body {
            padding: 30px;
        }
        .info-item {
            display: flex;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px dashed #eaeaea;
        }
        .info-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        .info-label {
            font-weight: 600;
            color: #555;
            width: 180px;
            flex-shrink: 0;
        }
        .info-value {
            color: #222;
            flex: 1;
            word-break: break-word;
        }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .badge-admin {
            background: #ffeaea;
            color: #e74c3c;
        }
        .badge-user {
            background: #e8f4fc;
            color: #3498db;
        }
        .badge-active {
            background: #e8f7ee;
            color: #27ae60;
        }
        .badge-inactive {
            background: #fdeee0;
            color: #e67e22;
        }
        .back-link {
            display: inline-block;
            color: #4b6cb7;
            text-decoration: none;
            font-weight: 600;
            margin-top: 10px;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        .section-title {
            font-size: 20px;
            margin-bottom: 25px;
            color: #2c3e50;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="section-title">Мой профиль</h2>

    <div class="profile-card">
        <div class="profile-header">
            <h1><?= htmlspecialchars($user['username']) ?></h1>
            <p>Ваш аккаунт в системе</p>
        </div>

        <div class="profile-body">
            <div class="info-item">
                <div class="info-label">ID пользователя:</div>
                <div class="info-value"><?= (int)$user['id'] ?></div>
            </div>

            <div class="info-item">
                <div class="info-label">Логин:</div>
                <div class="info-value"><?= htmlspecialchars($user['login']) ?></div>
            </div>

            <div class="info-item">
                <div class="info-label">Email:</div>
                <div class="info-value"><?= htmlspecialchars($user['mail']) ?></div>
            </div>

            <div class="info-item">
                <div class="info-label">Роль:</div>
                <div class="info-value">
                    <?php if ($user['role'] === 'admin'): ?>
                        <span class="badge badge-admin">Администратор</span>
                    <?php else: ?>
                        <span class="badge badge-user">Пользователь</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="info-item">
                <div class="info-label">Дата регистрации:</div>
                <div class="info-value"><?= date('d.m.Y в H:i', strtotime($user['created_at'])) ?></div>
            </div>

            <div class="info-item">
                <div class="info-label">Последний вход:</div>
                <div class="info-value">
                    <?= $user['last_login'] ? date('d.m.Y в H:i', strtotime($user['last_login'])) : 'Еще не входил' ?>
                </div>
            </div>
        </div>
    </div>

    <a href="index.php" class="back-link">← Вернуться на главную</a>
</div>

</body>
</html>