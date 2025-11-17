<?php
require_once __DIR__ . '/db.php';

// текущий пользователь
$currentUser = $_SESSION['user'] ?? null;

// ID автобуса
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    echo "Неверный ID";
    exit;
}

// Грузим автобус
$stmt = $pdo->prepare("
    SELECT p.*, img.id AS image_id
    FROM product p
    LEFT JOIN product_images img 
        ON img.product_id = p.id AND img.is_main = 1
    WHERE p.id = :id
");
$stmt->execute([':id' => $id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    echo "Автобус не найден";
    exit;
}

// Характеристики
$propsStmt = $pdo->prepare("
    SELECT icon, text
    FROM product_properties
    WHERE product_id = :id
    ORDER BY sort_order
");
$propsStmt->execute([':id' => $id]);
$props = $propsStmt->fetchAll(PDO::FETCH_ASSOC);

// Картинка
$imgSrc = $product['image_id']
    ? 'image.php?id=' . $product['image_id']
    : 'images/no-image.jpg';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['name']) ?> — Автобусная компания «Столичная»</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <!-- ТВОИ общие стили -->
    <link rel="stylesheet" href="styles/header.css">
    <link rel="stylesheet" href="styles/footer.css">
    <link rel="stylesheet" href="styles/catalog.css">

    <!-- Новый дизайн страницы товара -->
    <link rel="stylesheet" href="styles/product.css">
</head>
<body>

<!-- ░░░░░░░░░░ ХЕДЕР (ОРИГИНАЛ ИЗ ТВОЕГО САЙТА) ░░░░░░░░░░ -->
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
                <li><a class="nav-link" href="index.php"><i class="bi bi-house-door"></i>Главная</a></li>
                <li><a class="nav-link active" href="catalog.php"><i class="bi bi-bus-front"></i>Каталог</a></li>
                <li><a class="nav-link" href="contacts.php"><i class="bi bi-telephone"></i>Контакты</a></li>
                <li><a class="nav-link" href="about.php"><i class="bi bi-info-circle"></i>О нас</a></li>
                <li><a class="nav-link" href="partners.php"><i class="bi bi-handshake"></i>Партнёрам</a></li>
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
<!-- ░░░░░░░░░░ КОНЕЦ ХЕДЕРА ░░░░░░░░░░ -->

<div class="product-wrapper">

    <!-- Большая обложка -->
    <div class="product-cover">
        <img src="<?= htmlspecialchars($imgSrc) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
    </div>

    <!-- Основная карточка -->
    <div class="product-card">

        <div class="product-header">
            <h1><?= htmlspecialchars($product['name']) ?></h1>
            <div class="product-price">
                от <?= (int)$product['price_per_hour'] ?> ₽/час
            </div>
        </div>

        <?php if ($props): ?>
        <div class="product-features">
            <?php foreach ($props as $p): ?>
                <div class="feature-item">
                    <i class="bi <?= htmlspecialchars($p['icon']) ?>"></i>
                    <span><?= htmlspecialchars($p['text']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if (!empty($product['long_description'])): ?>
        <div class="product-description">
            <h2>Описание</h2>
            <p><?= nl2br(htmlspecialchars($product['long_description'])) ?></p>
        </div>
        <?php endif; ?>

        <div class="product-actions">
            <a href="contacts.php" class="btn btn-primary btn-lg">
                <i class="bi bi-telephone"></i> Оставить заявку
            </a>

            <a href="catalog.php?category=<?= htmlspecialchars($product['category']) ?>" class="btn btn-outline-secondary btn-lg">
                ← Назад в каталог
            </a>
        </div>

    </div>
</div>

<!-- ░░░░░░░░░░ ФУТЕР (ОРИГИНАЛ) ░░░░░░░░░░ -->
<footer class="footer-custom">
    <div class="footer-container">
        <div class="footer-content">
            <div class="footer-section">
                <div class="footer-logo">
                    <img src="images/log.jpg" class="footer-logo-img">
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
                    <li><a href="payment-terms.php"><i class="bi bi-chevron-right"></i>Условия оплаты</a></li>
                    <li><a href="confidentiality.php"><i class="bi bi-chevron-right"></i>Конфиденциальность</a></li>
                    <li><a href="agreement.php"><i class="bi bi-chevron-right"></i>Пользовательское соглашение</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2004-2025 Автобусная компания «Столичная». Все права защищены.</p>
        </div>
    </div>
</footer>
<!-- ░░░░░░░░░░ КОНЕЦ ФУТЕРА ░░░░░░░░░░ -->

</body>
</html>
