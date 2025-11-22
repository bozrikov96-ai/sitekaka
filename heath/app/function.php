<?php
function pdo()
{
    static $pdo;
    if (!$pdo) {
        $pdo = new PDO("mysql:host=localhost;dbname=tabl", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
    return $pdo;
}

function getCurrentUser($id)
{
    $stmt = pdo()->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}
function redirect(string $url)     
{
    header("Location: http://heath/$url.php");
    exit;
}
function goods(){
    $goods = pdo()->prepare("SELECT * FROM goods ?");
    $goods->execute([]);
    $result = $goods->fetchAll();
}

?>
