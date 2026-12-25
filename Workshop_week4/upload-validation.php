<?php

$imageFile = null;
$imagePath = null;

if (isset($_FILES['file']) && $_FILES['file']['error'] !== UPLOAD_ERR_NO_FILE) {

    if ($_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Image upload failed.';
    } else {

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($_FILES['file']['tmp_name']);

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($allowedTypes[$mimeType])) {
            $errors[] = 'Only JPG, PNG and WEBP images are allowed.';
        } elseif ($_FILES['file']['size'] > 2 * 1024 * 1024) {
            $errors[] = 'Image must not exceed 2 MB.';
        } else {

            $imageFile = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mimeType];

            $uploadDirectory = __DIR__ . '/uploads/';

            if (!is_dir($uploadDirectory)) {
                $errors[] = 'Uploads folder does not exist.';
                $imageFile = null;
            } else {

                $imagePath = $uploadDirectory . $imageFile;

                if (!move_uploaded_file($_FILES['file']['tmp_name'], $imagePath)) {
                    $errors[] = 'Unable to upload image.';
                    $imageFile = null;
                    $imagePath = null;
                }
            }
        }
    }
}