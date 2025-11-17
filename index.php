<?php
require_once __DIR__ . '/db.php';

// Текущий пользователь из сессии (если залогинен)
$currentUser = $_SESSION['user'] ?? null;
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

    <title>Главная — Автобусная компания «Столичная»</title>
</head>
<body>
    <!-- Хедер -->
    <header class="custom-header">
        <div class="header-container">
            <!-- Логотип слева -->
            <a href="index.php" class="logo-container">
                <img src="images/log.jpg" alt="Логотип" class="logo-img">
                <div class="company-name">
                    <h1>Автобусная компания</h1>
                    <div class="subtitle">«Столичная»</div>
                </div>
            </a>

            <!-- Главное меню по центру -->
            <nav class="main-nav">
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">
                            <i class="bi bi-house-door"></i>Главная
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="catalog.php">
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
                            <i class="bi bi-handshake"></i>Партнерам
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Авторизация / текущий пользователь справа -->
            <div class="auth-buttons">
                <?php if ($currentUser): ?>
                    <span class="user-name">
                        <i class="bi bi-person-circle"></i>
                        <?php echo htmlspecialchars($currentUser); ?>
                    </span>
                    <a href="auth/logout.php" class="btn-logout-header">
                        <i class="bi bi-box-arrow-right"></i>Выйти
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

    <!-- Основной контент -->
    <div class="main-container">
        <!-- Левая колонка -->
        <div class="content-area">
            <!-- Герой-секция -->
            <section class="hero-section-main">
                <div class="hero-overlay">
                    <div class="hero-content-main">
                        <h1 class="hero-title-main">Автобусная компания «Столичная»</h1>
                        <p class="hero-subtitle-main">
                            Комфортабельные перевозки по всей России с заботой о вашей безопасности
                        </p>
                        <div class="hero-buttons-main">
                            <a href="catalog.php" class="btn-primary-main">
                                <i class="bi bi-bus-front"></i>Наши услуги
                            </a>
                            <a href="contacts.php" class="btn-secondary-main">
                                <i class="bi bi-telephone"></i>Связаться с нами
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Быстрый доступ -->
            <section class="quick-access-section">
                <div class="quick-access-grid">
                    <div class="quick-access-card">
                        <div class="quick-access-icon">
                            <i class="bi bi-clock"></i>
                        </div>
                        <h3>Расписание</h3>
                        <p>Актуальное расписание рейсов и маршрутов</p>
                    </div>
                    <div class="quick-access-card">
                        <div class="quick-access-icon">
                            <i class="bi bi-credit-card"></i>
                        </div>
                        <h3>Онлайн-оплата</h3>
                        <p>Быстрая и безопасная оплата онлайн</p>
                    </div>
                    <div class="quick-access-card">
                        <div class="quick-access-icon">
                            <i class="bi bi-map"></i>
                        </div>
                        <h3>Маршруты</h3>
                        <p>Подробные карты и схемы маршрутов</p>
                    </div>
                </div>
            </section>

            <!-- О компании -->
            <section class="about-section">
                <h2 class="section-title">
                    <i class="bi bi-building"></i>О компании
                </h2>
                <div class="about-content">
                    <div class="about-text">
                        <p>
                            Компания «Столичная» основана в 2004 году как небольшое частное предприятие.
                            Сегодня мы — надежный партнер для корпоративных клиентов, туристических групп и
                            частных лиц по всей России. За годы работы мы перевезли более 1 миллиона
                            пассажиров и заслужили доверие тысяч клиентов.
                        </p>

                        <div class="stats-grid">
                            <div class="stat-item">
                                <div class="stat-number">Лучшие</div>
                                <div class="stat-label">на рынке</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">Лучшие</div>
                                <div class="stat-label">автобусы</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">Довольные</div>
                                <div class="stat-label">клиенты</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">Комфорт</div>
                                <div class="stat-label">++</div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Наши преимущества -->
            <section class="features-section">
                <h2 class="section-title">
                    <i class="bi bi-star"></i>Наши преимущества
                </h2>
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-bus-front"></i>
                        </div>
                        <h3>Современные автобусы</h3>
                        <p>
                            Новый комфортабельный автопарк 2020–2023 годов выпуска с кондиционерами,
                            Wi-Fi и USB-разъёмами
                        </p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-person-check"></i>
                        </div>
                        <h3>Опытные водители</h3>
                        <p>
                            Профессиональные водители со стажем более 10 лет, прошедшие
                            специальную подготовку
                        </p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h3>Страхование</h3>
                        <p>
                            Полная страховка пассажиров и багажа на сумму до 2 000 000 рублей
                            на всю поездку
                        </p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-currency-exchange"></i>
                        </div>
                        <h3>Доступные цены</h3>
                        <p>
                            Конкурентные цены при высоком качестве обслуживания. Система скидок
                            для постоянных клиентов
                        </p>
                    </div>
                </div>
            </section>

            <!-- Основные направления -->
            <section class="directions-section">
                <h2 class="section-title">
                    <i class="bi bi-signpost-split"></i>Основные направления
                </h2>
                <div class="directions-grid">
                    <div class="direction-card">
                        <div class="direction-icon">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <h3>Межгородние перевозки</h3>
                        <p>
                            Регулярные рейсы между городами России с комфортабельными автобусами.
                            Маршруты по всей стране от Калининграда до Владивостока
                        </p>
                    </div>
                    <div class="direction-card">
                        <div class="direction-icon">
                            <i class="bi bi-binoculars"></i>
                        </div>
                        <h3>Туристические маршруты</h3>
                        <p>
                            Экскурсионные программы и туристические поездки по интересным местам России:
                            Золотое кольцо, Карелия, Байкал и многое другое
                        </p>
                    </div>
                    <div class="direction-card">
                        <div class="direction-icon">
                            <i class="bi bi-briefcase"></i>
                        </div>
                        <h3>Корпоративные перевозки</h3>
                        <p>
                            Трансфер для сотрудников, бизнес-мероприятий и корпоративных поездок.
                            Индивидуальный подход к каждому клиенту
                        </p>
                    </div>
                </div>
            </section>
        </div>

        <!-- Правая колонка -->
        <aside class="sidebar">
            <!-- Поиск -->
            <div class="sidebar-widget">
                <h3 class="widget-title">Поиск по сайту</h3>
                <form class="search-form" id="searchForm">
                    <input type="text" class="search-input" placeholder="Введите запрос...">
                    <button type="submit" class="search-btn">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
            </div>

            <!-- Партнёры -->
            <div class="sidebar-widget">
                <h3 class="widget-title">Наши партнеры</h3>
                <div class="partners-grid">
                    <a href="https://bus.tutu.ru" class="partner-link" target="_blank">
                        <img src="images/tutu.png" alt="tutu" class="partner-logo">
                        <p>tutu</p>
                    </a>
                    <a href="https://mosgortrans.ru/" class="partner-link" target="_blank">
                        <img src="images/banner1.png" alt="Московский транспорт" class="partner-logo">
                        <p>Московский транспорт</p>
                    </a>
                    <a href="https://avtovokzaly.ru/" class="partner-link" target="_blank">
                        <img src="images/banner2.png" alt="Расписание автобусов" class="partner-logo">
                        <p>Расписание автобусов</p>
                    </a>
                </div>
            </div>

            <!-- Наши автобусы -->
            <div class="sidebar-widget">
                <h3 class="widget-title">Наши автобусы</h3>
                <div class="specials-grid">
                    <div class="special-card">
                        <img src="images/bus-city.png" alt="Комфорт-класс" class="special-image">
                        <div class="special-content">
                            <h4>Комфорт-класс</h4>
                            <p>Автобусы с увеличенным пространством для ног и индивидуальными мониторами</p>
                        </div>
                    </div>
                    <div class="special-card">
                        <img src="images/bus-tourist.jpg" alt="Туристические" class="special-image">
                        <div class="special-content">
                            <h4>Туристические</h4>
                            <p>Специально оборудованные автобусы для длительных поездок</p>
                        </div>
                    </div>
                    <div class="special-card">
                        <img src="images/bus-city.jpg" alt="Бизнес-класс" class="special-image">
                        <div class="special-content">
                            <h4>Бизнес-класс</h4>
                            <p>Премиальные автобусы для корпоративных клиентов</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Акции и скидки -->
            <div class="sidebar-widget">
                <h3 class="widget-title">Акции и скидки</h3>
                <div class="discounts-grid">
                    <div class="discount-card">
                        <div class="discount-badge">-15%</div>
                        <h4>Первая поездка</h4>
                        <p>Скидка 15% на первый заказ для новых клиентов</p>
                    </div>
                    <div class="discount-card">
                        <div class="discount-badge">-25%</div>
                        <h4>Групповой заказ</h4>
                        <p>Скидка до 25% для групп от 10 человек</p>
                    </div>
                </div>
            </div>

            <!-- Отзывы -->
            <div class="sidebar-widget">
                <h3 class="widget-title">Отзывы клиентов</h3>
                <div class="reviews-grid">
                    <div class="review-card">
                        <div class="review-text">
                            "Отличный сервис, комфортные автобусы и вежливые водители. Рекомендую!"
                        </div>
                        <div class="review-author">— Иван Петров</div>
                    </div>
                    <div class="review-card">
                        <div class="review-text">
                            "Пользуюсь услугами компании регулярно. Всегда вовремя и комфортно."
                        </div>
                        <div class="review-author">— Мария Сидорова</div>
                    </div>
                </div>
            </div>
        </aside>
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
                        <li><a href="payment-terms.php"><i class="bi bi-chevron-right"></i>Условия оплаты</a></li>
                        <li><a href="confidentiality.php"><i class="bi bi-chevron-right"></i>Конфиденциальность</a></li>
                        <li><a href="agreement.php"><i class="bi bi-chevron-right"></i>Пользовательское соглашение</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="footer-bottom-content">
                    <p>&copy; 2004–2025 Автобусная компания «Столичная». Все права защищены.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Скрипты -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Подсветка активного пункта меню
        const currentPage = window.location.pathname.split('/').pop();
        document.querySelectorAll('.nav-link').forEach(link => {
            if (link.getAttribute('href') === currentPage) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });

        // Поиск по сайту (заглушка)
        const searchForm = document.getElementById('searchForm');
        if (searchForm) {
            searchForm.addEventListener('submit', function (e) {
                e.preventDefault();
                const query = this.querySelector('.search-input').value.trim();
                if (query) {
                    alert(`Выполняется поиск: "${query}"`);
                }
            });
        }
    </script>
</body>
</html>
