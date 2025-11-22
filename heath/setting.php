<?php
session_start();

// Если отправлена форма — сохраняем цвет
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bg_color'])) {
    $_SESSION['bg_color'] = $_POST['bg_color'];
    header("Location: index.php"); // Возвращаемся на главную
    exit;
}

// Текущий цвет (из сессии или по умолчанию)
$currentColor = $_SESSION['bg_color'] ?? '#ffffff';
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Настройки</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
            background: #f5f5f5;
        }

        .form-group {
            margin: 20px 0;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input[type="color"] {
            width: 80px;
            height: 40px;
            border: none;
            border-radius: 4px;
        }

        .btn {
            padding: 10px 20px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .btn:hover {
            background: #218838;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #007bff;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <h2>Настройки сайта</h2>

    <form method="POST">
        <div class="form-group">
            <label for="bg_color">Цвет фона сайта:</label>
            <input type="color" id="bg_color" name="bg_color" value="<?php echo htmlspecialchars($currentColor); ?>">
        </div>

        <button type="submit" class="btn">Сохранить</button>
    </form>

    <br>
    <a href="index.php" class="back-link">← Вернуться на главную</a>

</body>

</html>