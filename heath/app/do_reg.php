<?php
session_start();

require_once "function.php";

// registration($_POST['login'], $_POST['password']);
$login = $_POST['login'];
$password = $_POST['password'];
$mail = trim($_POST['mail'] ?? '');

$stmt = pdo()->prepare("INSERT INTO users (login, password, mail) VALUES(?, ?, ?)");
$stmt->execute([
    $login,
    $password,
    $mail,
]);

redirect('auth');