<?php
require __DIR__ . '/connect.php';
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare('SELECT resource_id, resource_title, MainImage FROM Resources WHERE resource_id=:id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record)
    exit('Resource not found.');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Resources WHERE resource_id=:id');
        $del->execute(['id' => $id]);
        if (!empty($record['MainImage'])) {
            $path = __DIR__ . '/uploads/' . basename($record['MainImage']);
            if (is_file($path))
                unlink($path);
        }
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This resource could not be deleted.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Delete Resource</title>
    <link rel="stylesheet" href="workshop1.css">
</head>

<body>
    <main class="container">
        <h1>Delete Resource</h1>
        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
        <p>Are you sure you want to delete
            <strong><?= htmlspecialchars($record['resource_title'], ENT_QUOTES, 'UTF-8') ?></strong>?</p>
        <form method="post"><button type="submit">Yes, delete</button> <a href="index.php">Cancel</a></form>
    </main>
</body>

</html>