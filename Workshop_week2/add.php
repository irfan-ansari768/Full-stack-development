<?php
require __DIR__ . '/connect.php';

$errors = [];
$title = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must fit the title column.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'INSERT INTO MainTable (MainTitle) VALUES (:title)'
        );
        $stmt->execute(['title' => $title]);
        header('Location: index.php');
        exit;
    }
}
?>
<?php if ($errors): ?>
    <ul class="errors">
    <?php foreach ($errors as $error): ?>
        <li><?= htmlspecialchars($error) ?></li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post">
    <label for="title">Title</label>
    <input type="text" id="title" name="title"
           value="<?= htmlspecialchars($title) ?>">


    <button type="submit">Add</button>
</form>

