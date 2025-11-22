<?php
session_start();
$conn = new PDO("mysql:host=localhost;dbname=tabl", "root", "");
$login = $_POST['login'];
$password = $_POST['password'];

// var_dump($login, $password);
$stmt = $conn->prepare("SELECT * FROM users WHERE login=? AND password=?");
$stmt->execute([$login,$password]);
$user = $stmt->fetch();
// var_dump($user);


if($stmt->rowCount()){
    $_SESSION ['uid'] = $user ['id'];
    header ("Location: http://heath/");
}else {
    $_SESSION ['last_error'] = "Данные введены неверно!";
    header("Location:  http://heath/auth.php");
}




?>