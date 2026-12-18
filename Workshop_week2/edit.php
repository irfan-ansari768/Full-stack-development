<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT MainID, MainTitle FROM MainTable WHERE MainID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$title = $record['MainTitle'];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'UPDATE MainTable SET MainTitle = :title WHERE MainID = :id'
        );
        $stmt->execute(['title' => $title, 'id' => $id]);
        header('Location: index.php');
        exit;
    }
}
?>