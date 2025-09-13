<?php
$dsn = 'mysql:host=db;dbname=sampledb;charset=utf8';
$user = 'sampleuser';
$password = 'samplepass';

try {
    $pdo = new PDO($dsn, $user, $password);
} catch (PDOException $e) {
    echo 'DB接続エラー: ' . $e->getMessage();
    exit;
}

if (!empty($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = :id");
    $stmt->execute([':id' => $_GET['id']]);
}

header("Location: index.php");
exit;
