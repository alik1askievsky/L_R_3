<?php
require_once __DIR__ . '/db.php';

$currentUser = $_SESSION['user'] ?? null;

// Разрешаем только POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: catalog.php');
    exit;
}

// --- Валидация поля поиска ---
$q = trim($_POST['search_q'] ?? '');
$error = '';

if ($q === '') {
    $error = 'Введите хотя бы одну букву или начало названия.';
}

// Первая буква (для методички — поиск по первой букве)
if ($error === '') {
    $firstLetter = mb_strtoupper(mb_substr($q, 0, 1, 'UTF-8'), 'UTF-8');
}

// --- Загружаем все активные товары из БД ---
$stmt = $pdo->query("
    SELECT p.*, img.id AS image_id
    FROM product p
    LEFT JOIN product_images img
        ON img.product_id = p.id AND img.is_main = 1
    WHERE p.is_active = 1
    ORDER BY p.name
");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// --- Многомерный ассоциативный массив товаров по первой букве ---
// catalogByLetter['V'] = [ [товар1], [товар2], ... ]
$catalogByLetter = [];

foreach ($rows as $row) {
    $name = $row['name'] ?? '';
    if ($name === '') continue;

    $letter = mb_strtoupper(mb_substr($name, 0, 1, 'UTF-8'), 'UTF-8');

    if (!isset($catalogByLetter[$letter])) {
        $catalogByLetter[$letter] = [];
    }

    $catalogByLetter[$letter][] = [
        'id'        => (int)$row['id'],
        'name'      => $row['name'],
        'short'     => $row['short_description'],
        'long'      => $row['long_description'],
        'price'     => $row['price_per_hour'],
        'image_id'  => $row['image_id'],
        'category'  => $row['category'],
    ];
}

// --- Выбираем ОДИН наиболее подходящий автобус ---
$selectedBus = null;

if ($error === '') {
    if (!isset($catalogByLetter[$firstLetter])) {
        $error = 'По букве «' . htmlspecialchars($firstLetter) . '» автобусы не найдены.';
    } else {
        $candidates = $catalogByLetter[$firstLetter];

        // 1) Пытаемся найти автобус, название которого начинается с введённой строки (не только 1 буква)
        $upperQuery = mb_strtoupper($q, 'UTF-8');

        foreach ($candidates as $bus) {
            $nameUpper = mb_strtoupper($bus['name'], 'UTF-8');
            // Название начинается с введённой строки
            if (mb_strpos($nameUpper, $upperQuery) === 0) {
                $selectedBus = $bus;
                break;
            }
        }

        // 2) Если точного совпадения по началу нет — берём первый автобус на эту букву
        if ($selectedBus === null && !empty($candidates)) {
            $selectedBus = $candidates[0];
        }

        if ($selectedBus === null) {
            $error = 'По вашему запросу ничего не найдено.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Результат поиска — Автобусная компания «Столичная»</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Иконки -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <!-- Наши стили -->
    <link rel="stylesheet" href="styles/header.css">
    <link rel="stylesheet" href="styles/index.css">
    <link rel="stylesheet" href="styles/footer.css">
    <link rel="stylesheet" href="styles/catalog.css">
</head>
<body>
    <!-- Хедер (как в каталоге) -->
    <header class="custom-header">
        <div class="header-container">
            <a href="index.php" class="logo-container">
                <img src="images/log.jpg" alt="Логотип" class="logo-img">
                <div class="company-name">
                    <h1>Автобусная компания</h1>
                    <div class="subtitle">«Столичная»</div>
                </div>
            </a>

            <nav class="main-nav">
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="bi bi-house-door"></i>Главная
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="catalog.php">
                            <i class="bi bi-bus-front"></i>Каталог
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contacts.php">
                            <i class="bi bi-telephone"></i>Контакты
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">
                            <i class="bi bi-info-circle"></i>О нас
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="partners.php">
                            <i class="bi bi-handshake"></i>Партнёрам
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="auth-buttons">
                <?php if ($currentUser): ?>
                    <span class="user-name">
                        <i class="bi bi-person-circle"></i>
                        <?= htmlspecialchars($currentUser) ?>
                    </span>
                    <a href="auth/logout.php" class="btn-logout-header">
                        <i class="bi bi-box-arrow-right"></i> Выйти
                    </a>
                <?php else: ?>
                    <a href="auth/login.php" class="btn-login-header">
                        <i class="bi bi-box-arrow-in-right"></i>Войти
                    </a>
                    <a href="auth/registration.php" class="btn-register-header">
                        <i class="bi bi-person-plus"></i>Регистрация
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <div class="catalog-container">
        <h1 class="page-title">Результат поиска</h1>

        <?php if ($error !== ''): ?>
            <div class="alert alert-warning mb-4">
                <?= $error ?>
            </div>
            <a href="catalog.php" class="btn btn-outline-secondary">
                ← Вернуться в каталог
            </a>
        <?php else: ?>
            <p class="mb-3">
                По запросу
                <strong>«<?= htmlspecialchars($q) ?>»</strong>
                найден автобус:
            </p>

            <?php
                $bus = $selectedBus;
                $imgSrc = $bus['image_id']
                    ? 'image.php?id=' . (int)$bus['image_id']
                    : 'images/no-image.jpg';
            ?>

            <div class="buses-grid">
                <div class="bus-card">
                    <div class="bus-image">
                        <img src="<?= htmlspecialchars($imgSrc) ?>" 
                             alt="<?= htmlspecialchars($bus['name']) ?>">
                    </div>
                    <div class="bus-info">
                        <h3 class="bus-name"><?= htmlspecialchars($bus['name']) ?></h3>

                        <?php if (!empty($bus['short'])): ?>
                            <p class="bus-description">
                                <?= htmlspecialchars($bus['short']) ?>
                            </p>
                        <?php endif; ?>

                        <div class="bus-price">
                            от <?= (int)$bus['price'] ?> ₽/час
                        </div>

                        <a href="product.php?id=<?= (int)$bus['id'] ?>"
                           class="btn-bus-details"
                           style="text-decoration:none; display:inline-flex; align-items:center; gap:8px; margin-top:10px;">
                            <i class="bi bi-info-circle"></i>
                            <span>Подробнее</span>
                        </a>
                    </div>
                </div>
            </div>

            <a href="catalog.php" class="btn btn-outline-secondary mt-4">
                ← Вернуться в каталог
            </a>
        <?php endif; ?>
    </div>

    <!-- Футер -->
    <footer class="footer-custom">
        <div class="footer-container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-logo">
                        <img src="images/log.jpg" alt="Логотип" class="footer-logo-img">
                        <div>
                            <h4>Автобусная компания «Столичная»</h4>
                            <p>Комфортные перевозки по России с 2004 года</p>
                        </div>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h5><i class="bi bi-info-circle"></i> Информация</h5>
                    <ul class="footer-links">
                        <li><a href="about.php"><i class="bi bi-chevron-right"></i>О нас</a></li>
                        <li><a href="catalog.php"><i class="bi bi-chevron-right"></i>Услуги</a></li>
                        <li><a href="contacts.php"><i class="bi bi-chevron-right"></i>Контакты</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h5><i class="bi bi-file-text"></i> Документы</h5>
                    <ul class="footer-links">
                        <li><a href="refund.php"><i class="bi bi-chevron-right"></i>Условия возврата</a></li>
                        <li><a href="payment-terms.php"><i class="bi би-chevron-right"></i>Условия оплаты</a></li>
                        <li><a href="confidentiality.php"><i class="bi bi-chevron-right"></i>Конфиденциальность</a></li>
                        <li><a href="agreement.php"><i class="bi би-chevron-right"></i>Пользовательское соглашение</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <div class="footer-bottom-content">
                    <p>&copy; 2004-2025 Автобусная компания «Столичная». Все права защищены.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
