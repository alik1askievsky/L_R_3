<?php
// image.php — выводит картинку из таблицы product_images по id

require_once __DIR__ . '/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    http_response_code(404);
    exit('No image id');
}

$stmt = $pdo->prepare("
    SELECT image_data, mime_type
    FROM product_images
    WHERE id = :id
    LIMIT 1
");
$stmt->execute([':id' => $id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    http_response_code(404);
    exit('Image not found');
}

// ВАЖНО: никаких echo/HTML до этих заголовков!
header('Content-Type: ' . $row['mime_type']);
echo $row['image_data'];
