<?php
require_once __DIR__ . '/db.php';

// текущий пользователь из сессии (если залогинен)
$currentUser = $_SESSION['user'] ?? null;

// --- Настройки категорий ---
$categoryTitles = [
    'tourist'   => ['icon' => 'bi-globe',          'title' => 'Туристические автобусы'],
    'city'      => ['icon' => 'bi-building',       'title' => 'Городские автобусы'],
    'school'    => ['icon' => 'bi-backpack',       'title' => 'Школьные автобусы'],
    'intercity' => ['icon' => 'bi-signpost-split', 'title' => 'Междугородние автобусы'],
];
$allowedCategories = array_keys($categoryTitles);

// --- Читаем выбранную категорию из GET ---
$category = $_GET['category'] ?? null;
if ($category !== null && !in_array($category, $allowedCategories, true)) {
    // Если пришла левая категория — считаем, что фильтра нет
    $category = null;
}

// --- Загружаем автобусы из БД ---
$sql = "
    SELECT p.*, img.id AS image_id
    FROM product p
    LEFT JOIN product_images img 
        ON img.product_id = p.id AND img.is_main = 1
    WHERE p.is_active = 1
";
$params = [];

if ($category !== null) {
    $sql .= " AND p.category = :category";
    $params[':category'] = $category;
}

$sql .= "
    ORDER BY 
        FIELD(p.category, 'tourist','city','school','intercity'),
        p.sort_order, p.name
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// --- Загружаем свойства ---
$propsStmt = $pdo->query("
    SELECT product_id, icon, text
    FROM product_properties
    ORDER BY sort_order, id
");
$properties = $propsStmt->fetchAll(PDO::FETCH_ASSOC);

// --- Группируем свойства по продукту ---
$propsByProduct = [];
foreach ($properties as $row) {
    $propsByProduct[$row['product_id']][] = $row;
}

// --- Группируем продукты по категориям ---
$productsByCategory = [];
foreach ($products as $product) {
    $cat = $product['category'];
    if (!isset($productsByCategory[$cat])) {
        $productsByCategory[$cat] = [];
    }
    $productsByCategory[$cat][] = $product;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Иконки -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <!-- Наши стили -->
    <link rel="stylesheet" href="styles/header.css">
    <link rel="stylesheet" href="styles/index.css">
    <link rel="stylesheet" href="styles/footer.css">
    <link rel="stylesheet" href="styles/catalog.css">
    
    <title>Каталог автобусов — Автобусная компания «Столичная»</title>
</head>
<body>
    <!-- Хедер -->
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
        <h1 class="page-title">Каталог автобусов</h1>
        
        <!-- Поисковая строка (по методичке: первая буква / начало названия, POST → search.php) -->
        <section class="search-section">
            <div class="search-container">
                <form name="f1" method="post" action="search.php" class="method-search-form">
                    <div class="search-box">
                        <input
                            type="search"
                            name="search_q"
                            class="search-input"
                            placeholder="Введите первую букву или начало названия автобуса..."
                            required
                        >
                        <button type="submit" class="search-submit-btn">
                            <i class="bi bi-search"></i>
                            <span>Поиск</span>
                        </button>
                    </div>
                    <div class="search-hint">
                        Поиск выполняется по первой букве / началу названия. Результат — один наиболее подходящий автобус.
                    </div>
                </form>
            </div>
        </section>
        
        <!-- Навигация по категориям (через GET-параметр) -->
        <div class="category-nav">
            <?php foreach ($categoryTitles as $catKey => $catInfo): ?>
                <a href="catalog.php?category=<?= htmlspecialchars($catKey) ?>"
                   class="category-link <?= $category === $catKey ? 'active' : '' ?>">
                    <i class="bi <?= htmlspecialchars($catInfo['icon']) ?>"></i>
                    <?= htmlspecialchars($catInfo['title']) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <?php
        // Если выбрана конкретная категория
        if ($category !== null):
            if (empty($productsByCategory[$category])): ?>
                <section class="category-section">
                    <div class="category-header">
                        <div class="category-icon">
                            <i class="bi <?= htmlspecialchars($categoryTitles[$category]['icon']) ?>"></i>
                        </div>
                        <h2 class="category-title">
                            <?= htmlspecialchars($categoryTitles[$category]['title']) ?>
                        </h2>
                    </div>
                    <p>В этой категории пока нет автобусов.</p>
                </section>
            <?php else: ?>
                <section class="category-section">
                    <div class="category-header">
                        <div class="category-icon">
                            <i class="bi <?= htmlspecialchars($categoryTitles[$category]['icon']) ?>"></i>
                        </div>
                        <h2 class="category-title">
                            <?= htmlspecialchars($categoryTitles[$category]['title']) ?>
                        </h2>
                    </div>

                    <div class="buses-grid">
                        <?php foreach ($productsByCategory[$category] as $product): ?>
                            <?php
                                $pid   = (int)$product['id'];
                                $props = $propsByProduct[$pid] ?? [];

                                $searchParts = [
                                    $product['name'] ?? '',
                                    $product['short_description'] ?? '',
                                    $product['long_description'] ?? '',
                                ];
                                foreach ($props as $p) {
                                    $searchParts[] = $p['text'];
                                }
                                $searchAttr = mb_strtolower(implode(' ', $searchParts), 'UTF-8');

                                $imgSrc = $product['image_id']
                                    ? 'image.php?id=' . (int)$product['image_id']
                                    : 'images/no-image.jpg';
                            ?>
                            <div class="bus-card" data-search="<?= htmlspecialchars($searchAttr, ENT_QUOTES, 'UTF-8') ?>">
                                <div class="bus-image">
                                    <img src="<?= htmlspecialchars($imgSrc) ?>" 
                                         alt="<?= htmlspecialchars($product['name']) ?>">
                                </div>
                                <div class="bus-info">
                                    <h3 class="bus-name"><?= htmlspecialchars($product['name']) ?></h3>
                                    <p class="bus-description">
                                        <?= htmlspecialchars($product['short_description'] ?? '') ?>
                                    </p>

                                    <?php if ($props): ?>
                                        <ul class="bus-features">
                                            <?php foreach ($props as $p): ?>
                                                <li>
                                                    <i class="bi <?= htmlspecialchars($p['icon']) ?>"></i>
                                                    <?= htmlspecialchars($p['text']) ?>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>

                                    <?php if (!empty($product['long_description'])): ?>
                                        <div class="bus-long-description" style="display: none; margin-top: 10px;">
                                            <?= nl2br(htmlspecialchars($product['long_description'])) ?>
                                        </div>
                                    <?php endif; ?>

                                    <div class="bus-price">
                                        от <?= (int)$product['price_per_hour'] ?> ₽/час
                                    </div>

                                    <div class="d-flex flex-column gap-2">
                                        <?php if (!empty($product['long_description'])): ?>
                                            <a href="product.php?id=<?= (int)$product['id'] ?>"
                                                class="btn-bus-details"
                                                style="text-decoration:none; display:flex; justify-content:center; align-items:center; gap:8px;">
                                                <i class="bi bi-info-circle"></i>
                                                <span>Подробнее</span>
                                            </a>
                                        <?php endif; ?>

                                        <a href="contacts.php"
                                           class="btn-bus-details"
                                           style="text-decoration:none; display:flex; justify-content:center; align-items:center; gap:8px;">
                                            <i class="bi bi-telephone"></i>
                                            <span>Оставить заявку</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

        <?php
        // Если категория не выбрана — показываем все категории блоками
        else:
            foreach ($categoryTitles as $catKey => $catInfo):
                if (empty($productsByCategory[$catKey])) continue;
        ?>
            <section class="category-section" id="<?= htmlspecialchars($catKey) ?>">
                <div class="category-header">
                    <div class="category-icon">
                        <i class="bi <?= htmlspecialchars($catInfo['icon']) ?>"></i>
                    </div>
                    <h2 class="category-title"><?= htmlspecialchars($catInfo['title']) ?></h2>
                </div>
                
                <div class="buses-grid">
                    <?php foreach ($productsByCategory[$catKey] as $product): ?>
                        <?php
                            $pid   = (int)$product['id'];
                            $props = $propsByProduct[$pid] ?? [];

                            $searchParts = [
                                $product['name'] ?? '',
                                $product['short_description'] ?? '',
                                $product['long_description'] ?? '',
                            ];
                            foreach ($props as $p) {
                                $searchParts[] = $p['text'];
                            }
                            $searchAttr = mb_strtolower(implode(' ', $searchParts), 'UTF-8');

                            $imgSrc = $product['image_id']
                                ? 'image.php?id=' . (int)$product['image_id']
                                : 'images/no-image.jpg';
                        ?>
                        <div class="bus-card" data-search="<?= htmlspecialchars($searchAttr, ENT_QUOTES, 'UTF-8') ?>">
                            <div class="bus-image">
                                <img src="<?= htmlspecialchars($imgSrc) ?>" 
                                     alt="<?= htmlspecialchars($product['name']) ?>">
                            </div>
                            <div class="bus-info">
                                <h3 class="bus-name"><?= htmlspecialchars($product['name']) ?></h3>
                                <p class="bus-description">
                                    <?= htmlspecialchars($product['short_description'] ?? '') ?>
                                </p>

                                <?php if ($props): ?>
                                    <ul class="bus-features">
                                        <?php foreach ($props as $p): ?>
                                            <li>
                                                <i class="bi <?= htmlspecialchars($p['icon']) ?>"></i>
                                                <?= htmlspecialchars($p['text']) ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>

                                <?php if (!empty($product['long_description'])): ?>
                                    <div class="bus-long-description" style="display: none; margin-top: 10px;">
                                        <?= nl2br(htmlspecialchars($product['long_description'])) ?>
                                    </div>
                                <?php endif; ?>

                                <div class="bus-price">
                                    от <?= (int)$product['price_per_hour'] ?> ₽/час
                                </div>

                                <div class="d-flex flex-column gap-2">
                                    <?php if (!empty($product['long_description'])): ?>
                                        <a href="product.php?id=<?= (int)$product['id'] ?>"
                                            class="btn-bus-details"
                                            style="text-decoration:none; display:flex; justify-content:center; align-items:center; gap:8px;">
                                            <i class="bi bi-info-circle"></i>
                                            <span>Подробнее</span>
                                        </a>
                                    <?php endif; ?>

                                    <a href="contacts.php"
                                       class="btn-bus-details"
                                       style="text-decoration:none; display:flex; justify-content:center; align-items:center; gap:8px;">
                                        <i class="bi bi-telephone"></i>
                                        <span>Оставить заявку</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php
            endforeach;
        endif;
        ?>

        <!-- Блок для "нет результатов" оставим для отчёта, но JS-поиска уже нет -->
        <div class="no-results" id="noResults" style="display: none;">
            <i class="bi bi-search"></i>
            <h3>Ничего не найдено</h3>
            <p>Попробуйте изменить поисковый запрос или выберите другую категорию</p>
        </div>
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
    
    <script>
        // Анимация появления карточек
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity   = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.bus-card').forEach(card => {
            card.style.opacity   = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(card);
        });
    </script>
</body>
</html>
