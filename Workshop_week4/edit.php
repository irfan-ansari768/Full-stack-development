<?php
require __DIR__ . '/connect.php';
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare('SELECT * FROM Resources WHERE resource_id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record)
    exit('Resource not found.');
$title = $record['resource_title'];
$description = $record['description'] ?? '';
$link = $record['resource_link'] ?? '';
$courseId = $record['course_id'] ?? '';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $link = trim($_POST['link'] ?? '');
    $courseId = trim($_POST['course_id'] ?? '');
    if ($title === '' || mb_strlen($title) > 150)
        $errors[] = 'Resource title is required (maximum 150 characters).';
    if ($link !== '' && (!filter_var($link, FILTER_VALIDATE_URL) || mb_strlen($link) > 500))
        $errors[] = 'Enter a valid resource URL (maximum 500 characters).';
    $courseValue = null;
    if ($courseId !== '') {
        $courseValue = filter_var($courseId, FILTER_VALIDATE_INT);
        if ($courseValue === false || $courseValue < 1)
            $errors[] = 'Course ID must be a positive whole number.';
        else {
            $check = $pdo->prepare('SELECT COUNT(*) FROM Courses WHERE course_id=:id');
            $check->execute(['id' => $courseValue]);
            if ((int) $check->fetchColumn() === 0)
                $errors[] = 'That Course ID does not exist.';
        }
    }
    if (!$errors)
        require __DIR__ . '/upload-validation.php';
    if (!$errors) {
        try {
            $stmt = $pdo->prepare('UPDATE Resources SET resource_title=:title, description=:description, resource_link=:link, course_id=:course_id, MainImage=COALESCE(:image, MainImage) WHERE resource_id=:id');
            $stmt->execute(['title' => $title, 'description' => $description, 'link' => $link !== '' ? $link : null, 'course_id' => $courseValue, 'image' => $imageFile, 'id' => $id]);
            if ($imageFile !== null && !empty($record['MainImage'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['MainImage']);
                if (is_file($oldPath))
                    unlink($oldPath);
            }
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath))
                unlink($imagePath);
            error_log($e->getMessage());
            $errors[] = 'The resource could not be updated. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Resource</title>
    <link rel="stylesheet" href="workshop1.css">
    <link rel="stylesheet" href="workshop-additions.css">
</head>

<body>
    <main class="container">
        <h1>Edit Resource</h1>
        <?php if ($errors): ?>
            <ul class="errors"><?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?>
            </ul><?php endif; ?>
        <?php if (!empty($record['MainImage'])): ?>
            <p>Current image:</p><img src="uploads/<?= rawurlencode($record['MainImage']) ?>" alt=""
                style="max-width:180px"><?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <label for="title">Resource title</label>
            <input type="text" id="title" name="title" maxlength="150" required
                value="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>">
            <label for="description">Description</label>
            <textarea id="description"
                name="description"><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></textarea>
            <label for="link">Resource URL</label>
            <input type="url" id="link" name="link" maxlength="500"
                value="<?= htmlspecialchars($link, ENT_QUOTES, 'UTF-8') ?>">
            <label for="course_id">Course ID (optional)</label>
            <input type="number" id="course_id" name="course_id" min="1"
                value="<?= htmlspecialchars((string) $courseId, ENT_QUOTES, 'UTF-8') ?>">
            <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
            <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

            <button type="submit">Save changes</button> <a href="index.php">Cancel</a>
        </form>
    </main>
</body>

</html>