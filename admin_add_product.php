<?php
require_once __DIR__ . '/db.php';

// --- ПРОВЕРКА АДМИНА ---
// В db.php уже может быть session_start(), поэтому здесь НЕ вызываем ещё раз
$currentUser = $_SESSION['user'] ?? null;

// кто считается админом
$allowedAdmins = ['admin12']; // добавишь сюда свои логины при желании

if (!$currentUser || !in_array($currentUser, $allowedAdmins, true)) {
    header('HTTP/1.1 403 Forbidden');
    echo 'Доступ запрещён';
    exit;
}

// --- НАСТРОЙКИ КАТЕГОРИЙ (как в каталоге) ---
$categoryTitles = [
    'tourist'   => 'Туристические автобусы',
    'city'      => 'Городские автобусы',
    'school'    => 'Школьные автобусы',
    'intercity' => 'Междугородние автобусы',
];
$allowedCategories = array_keys($categoryTitles);

// --- ПЕРЕМЕННЫЕ ДЛЯ ФОРМЫ ---
$errors = [];
$successMessage = '';

$category          = $_POST['category']          ?? '';
$name              = $_POST['name']              ?? '';
$shortDescription  = $_POST['short_description'] ?? '';
$longDescription   = $_POST['long_description']  ?? '';
$pricePerHour      = $_POST['price_per_hour']    ?? '';
$sortOrder         = $_POST['sort_order']        ?? '100';
$isActive          = isset($_POST['is_active']) ? 1 : 0;

// характеристики (иконки + текст, массивы)
$propIcons = $_POST['prop_icon'] ?? [];
$propTexts = $_POST['prop_text'] ?? [];

// --- ОБРАБОТКА ОТПРАВКИ ФОРМЫ ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Валидация полей товара
    $category         = trim($category);
    $name             = trim($name);
    $shortDescription = trim($shortDescription);
    $longDescription  = trim($longDescription);
    $pricePerHour     = trim($pricePerHour);
    $sortOrder        = trim($sortOrder);

    if ($category === '' || !in_array($category, $allowedCategories, true)) {
        $errors[] = 'Выберите корректную категорию.';
    }

    if ($name === '') {
        $errors[] = 'Введите название автобуса.';
    }

    if ($pricePerHour === '' || !is_numeric($pricePerHour) || $pricePerHour < 0) {
        $errors[] = 'Укажите корректную цену за час.';
    }

    if ($sortOrder !== '' && !ctype_digit($sortOrder)) {
        $errors[] = 'Порядок сортировки должен быть целым числом.';
    }

    // --- ПРОВЕРКА ФАЙЛА ИЗОБРАЖЕНИЯ ---
    $imageData = null;
    $imageMime = null;

    if (empty($_FILES['image']['name'])) {
        // делаем картинку обязательной
        $errors[] = 'Выберите файл изображения.';
    } else {
        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            // покажем код ошибки для отладки
            $errors[] = 'Ошибка при загрузке изображения. Код: ' . (int)$_FILES['image']['error'];
        } else {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
            $tmpName      = $_FILES['image']['tmp_name'];
            $mime         = mime_content_type($tmpName);

            if (!in_array($mime, $allowedTypes, true)) {
                $errors[] = 'Изображение должно быть в формате JPG, PNG или WEBP.';
            } else {
                // Ограничим размер, например, 5 МБ
                if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
                    $errors[] = 'Размер файла изображения не должен превышать 5 МБ.';
                } else {
                    $imageData = file_get_contents($tmpName);
                    $imageMime = $mime;
                }
            }
        }
    }

    // Если нет ошибок — сохраняем в БД
    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            // 1) Вставляем в product
            $stmt = $pdo->prepare("
                INSERT INTO product (
                    category,
                    name,
                    short_description,
                    long_description,
                    price_per_hour,
                    sort_order,
                    is_active
                ) VALUES (
                    :category,
                    :name,
                    :short_description,
                    :long_description,
                    :price_per_hour,
                    :sort_order,
                    :is_active
                )
            ");

            $stmt->execute([
                ':category'          => $category,
                ':name'              => $name,
                ':short_description' => $shortDescription,
                ':long_description'  => $longDescription,
                ':price_per_hour'    => $pricePerHour,
                ':sort_order'        => $sortOrder === '' ? 100 : (int)$sortOrder,
                ':is_active'         => $isActive,
            ]);

            $productId = (int)$pdo->lastInsertId();

            // 2) Вставляем картинку в product_images (обязательно, т.к. выше уже проверили)
            $stmtImg = $pdo->prepare("
                INSERT INTO product_images (product_id, image_data, mime_type, is_main, created_at)
                VALUES (:product_id, :image_data, :mime_type, 1, NOW())
            ");

            $stmtImg->bindValue(':product_id', $productId, PDO::PARAM_INT);
            $stmtImg->bindValue(':image_data', $imageData, PDO::PARAM_LOB);
            $stmtImg->bindValue(':mime_type', $imageMime, PDO::PARAM_STR);
            $stmtImg->execute();

            // 3) Характеристики (product_properties)
            if (!empty($propIcons) && !empty($propTexts)) {
                $stmtProp = $pdo->prepare("
                    INSERT INTO product_properties (product_id, icon, text, sort_order)
                    VALUES (:product_id, :icon, :text, :sort_order)
                ");

                $sort = 1;
                for ($i = 0; $i < count($propIcons); $i++) {
                    $icon = trim($propIcons[$i] ?? '');
                    $text = trim($propTexts[$i] ?? '');
                    if ($icon === '' && $text === '') {
                        continue; // пустую строку пропускаем
                    }

                    $stmtProp->execute([
                        ':product_id' => $productId,
                        ':icon'       => $icon,
                        ':text'       => $text,
                        ':sort_order' => $sort++,
                    ]);
                }
            }

            $pdo->commit();

            $successMessage = 'Автобус успешно добавлен.';

            // Очистим форму
            $category         = '';
            $name             = '';
            $shortDescription = '';
            $longDescription  = '';
            $pricePerHour     = '';
            $sortOrder        = '100';
            $isActive         = 1;
            $propIcons        = [];
            $propTexts        = [];

        } catch (PDOException $e) {
            // ГЛАВНОЕ ИЗМЕНЕНИЕ: откатываем транзакцию только если она ещё активна
            if ($pdo->inTransaction()) {
                try {
                    $pdo->rollBack();
                } catch (PDOException $e2) {
                    // если сервер уже отвалился, просто игнорируем вторую ошибку
                }
            }

            $errors[] = 'Ошибка при сохранении в базу данных. Попробуйте ещё раз.';
            // Для жёсткой отладки можешь временно раскомментировать:
            // $errors[] = $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавление автобуса — админка</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
<div class="container my-5">
    <h1 class="mb-4">Добавление автобуса в каталог</h1>

    <a href="catalog.php" class="btn btn-outline-secondary mb-3">
        ← Вернуться в каталог
    </a>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php elseif ($successMessage): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($successMessage) ?>
        </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="card p-4 shadow-sm">
        <h4 class="mb-3">Основная информация</h4>

        <div class="mb-3">
            <label class="form-label">Категория</label>
            <select name="category" class="form-select" required>
                <option value="">— выберите категорию —</option>
                <?php foreach ($categoryTitles as $key => $title): ?>
                    <option value="<?= htmlspecialchars($key) ?>"
                        <?= $category === $key ? 'selected' : '' ?>>
                        <?= htmlspecialchars($title) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Название автобуса</label>
            <input type="text" name="name" class="form-control"
                   value="<?= htmlspecialchars($name) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Краткое описание</label>
            <textarea name="short_description" rows="2" class="form-control"
                      placeholder="Отображается в карточке"><?= htmlspecialchars($shortDescription) ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Подробное описание</label>
            <textarea name="long_description" rows="4" class="form-control"
                      placeholder="Можно оставить пустым"><?= htmlspecialchars($longDescription) ?></textarea>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Цена за час (₽)</label>
                <input type="number" name="price_per_hour" class="form-control" min="0" step="1"
                       value="<?= htmlspecialchars($pricePerHour) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Порядок сортировки</label>
                <input type="number" name="sort_order" class="form-control" step="1"
                       value="<?= htmlspecialchars($sortOrder) ?>">
                <div class="form-text">Меньше число — выше в списке (по умолчанию 100)</div>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <div class="form-check">
                    <input type="checkbox" name="is_active" id="is_active" class="form-check-input"
                        <?= $isActive ? 'checked' : '' ?>>
                    <label for="is_active" class="form-check-label">Активен (показывать в каталоге)</label>
                </div>
            </div>
        </div>

        <hr class="my-4">

        <h4 class="mb-3">Основное изображение</h4>

        <div class="mb-3">
            <label class="form-label">Файл изображения (JPG, PNG, WEBP до 5 МБ)</label>
            <input type="file" name="image" class="form-control" accept="image/*" required>
        </div>

        <hr class="my-4">

        <h4 class="mb-3">Характеристики автобуса</h4>
        <p class="text-muted mb-2">
            В поле «Иконка» укажи класс Bootstrap Icons, например:
            <code>bi-people</code>, <code>bi-wifi</code>, <code>bi-snow</code>.
        </p>

        <?php
        // Сколько строк для характеристик показывать
        $rowsCount = max(3, count($propIcons));
        for ($i = 0; $i < $rowsCount; $i++):
            $iconVal = $propIcons[$i] ?? '';
            $textVal = $propTexts[$i] ?? '';
        ?>
            <div class="row mb-2">
                <div class="col-md-4">
                    <input type="text" name="prop_icon[]" class="form-control"
                           placeholder="Иконка (например, bi-people)"
                           value="<?= htmlspecialchars($iconVal) ?>">
                </div>
                <div class="col-md-8">
                    <input type="text" name="prop_text[]" class="form-control"
                           placeholder="Текст характеристики"
                           value="<?= htmlspecialchars($textVal) ?>">
                </div>
            </div>
        <?php endfor; ?>

        <div class="form-text mb-3">
            Пустые строки будут проигнорированы.
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Сохранить автобус
        </button>
    </form>
</div>
</body>
</html>
