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

// タスク追加
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['title'])) {
    $stmt = $pdo->prepare("INSERT INTO tasks (title) VALUES (:title)");
    $stmt->execute([':title' => $_POST['title']]);
    header("Location: index.php");
    exit;
}

// タスク一覧取得
$tasks = $pdo->query("SELECT * FROM tasks ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>タスク管理</title>
</head>
<body>
    <h1>タスク一覧</h1>
    <form method="POST" action="index.php">
        <input type="text" name="title" placeholder="タスクを入力" required>
        <button type="submit">追加</button>
    </form>
    <ul>
        <?php foreach ($tasks as $task): ?>
            <li>
                <?= htmlspecialchars($task['title'], ENT_QUOTES, 'UTF-8') ?>
                <a href="delete.php?id=<?= $task['id'] ?>">削除</a>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
