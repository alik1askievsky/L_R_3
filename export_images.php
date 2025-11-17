<?php
require_once __DIR__ . "/db.php";

// папка для сохранения
$exportDir = __DIR__ . "/exported_images";
if (!is_dir($exportDir)) {
    mkdir($exportDir, 0777, true);
}

$stmt = $pdo->query("SELECT id, product_id, image_data, mime_type FROM product_images");

foreach ($stmt as $row) {
    $ext = match ($row['mime_type']) {
        "image/jpeg" => ".jpg",
        "image/png"  => ".png",
        "image/webp" => ".webp",
        default      => ".bin"
    };

    $filename = $exportDir . "/product_" . $row['product_id'] . "_img_" . $row['id'] . $ext;
    file_put_contents($filename, $row['image_data']);
}

echo "Готово! Все фото сохранены в папке: exported_images";
