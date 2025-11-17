<?php
require_once __DIR__ . '/db.php';

// текущий пользователь из сессии (если залогинен)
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
    <link rel="stylesheet" href="styles/about.css">
    
    <title>О нас — Автобусная компания «Столичная»</title>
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
                        <a class="nav-link" href="index.php">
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
                        <a class="nav-link active" href="about.php">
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

            <!-- Кнопки авторизации / пользователь справа -->
            <div class="auth-buttons">
                <?php if ($currentUser): ?>
                    <span class="user-name">
                        <i class="bi bi-person-circle"></i>
                        <?php echo htmlspecialchars($currentUser); ?>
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

    <!-- Основной контент -->
    <div class="main-container about-page">
        <div class="content-area">
            <!-- Герой-секция о нас -->
            <section class="about-hero">
                <div class="hero-content">
                    <h1 class="hero-title">О компании</h1>
                    <p class="hero-subtitle">Более 20 лет надежных перевозок по России и Европе</p>
                </div>
            </section>

            <!-- Основной контент с боковой панелью -->
            <div class="about-main-content">
                <!-- Левая колонка - основной контент -->
                <div class="about-content-left">
                    <!-- Основной контент о компании -->
                    <section class="about-content-section">
                        <div class="about-text-block">
                            <h2 class="section-title">Наша история</h2>
                            <p class="about-text">
                                Автобусная Компания «СТОЛИЧНАЯ» была образована 30 апреля 2004 года. Основной вид деятельности — оказание транспортных услуг по перевозке пассажиров на комфортабельных автобусах по России и Европе. Мы предлагаем пассажирам безупречный сервис, комфорт и абсолютную безопасность в пути.
                            </p>
                            <p class="about-text">
                                Мэр Москвы открыл новый современный автовокзал Южные ворота.
                            </p>
                        </div>

                        <!-- Фотография компании -->
                        <div class="about-image-container">
                            <img src="images/history.png" alt="История компании Столичная" class="about-image">
                        </div>

                        <!-- Дополнительный текст -->
                        <div class="about-text-block">
                            <p class="about-text">
                                Наша компания обладает необходимыми ресурсами для оказания полного комплекса услуг по организации перевозок пассажиров, начиная от диспетчерской службы и заканчивая профессиональным водительским составом, имеющим опыт работы более 10 лет на автобусах данного класса. Пассажирские перевозки организованы на базе государственных требований, в соответствии с действующим законодательством РФ, и получена лицензия на данный вид деятельности.
                            </p>
                            <p class="about-text">
                                Недавно в структуру АК «СТОЛИЧНАЯ» вошли еще две фирмы «ДонАвтоЛайн» и «ЮЖНЫЙ ЭКСПРЕСС», специализирующиеся на маршрутах по Черноморскому побережью.
                            </p>
                        </div>
                    </section>

                    <!-- Преимущества компании -->
                    <section class="advantages-section">
                        <h2 class="section-title">Наши преимущества</h2>
                        <div class="advantages-grid">
                            <div class="advantage-card">
                                <div class="advantage-icon">
                                    <i class="bi bi-shield-check"></i>
                                </div>
                                <h3>Безопасность</h3>
                                <p>Все наши автобусы проходят регулярное техническое обслуживание и соответствуют международным стандартам безопасности.</p>
                            </div>
                            
                            <div class="advantage-card">
                                <div class="advantage-icon">
                                    <i class="bi bi-award"></i>
                                </div>
                                <h3>Качество</h3>
                                <p>Мы предлагаем пассажирам безупречный сервис и комфорт на протяжении всего пути следования.</p>
                            </div>
                            
                            <div class="advantage-card">
                                <div class="advantage-icon">
                                    <i class="bi bi-geo-alt"></i>
                                </div>
                                <h3>География</h3>
                                <p>Осуществляем перевозки по России и Европе, постоянно расширяя маршрутную сеть.</p>
                            </div>
                            
                            <div class="advantage-card">
                                <div class="advantage-icon">
                                    <i class="bi bi-people"></i>
                                </div>
                                <h3>Опыт</h3>
                                <p>Наши водители имеют опыт работы не менее 7 лет на автобусах данного класса.</p>
                            </div>
                        </div>
                    </section>

                    <!-- Статистика -->
                    <section class="stats-section">
                        <div class="stats-container">
                            <div class="stat-item">
                                <div class="stat-number">20+</div>
                                <div class="stat-text">Лет на рынке</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">150+</div>
                                <div class="stat-text">Автобусов в парке</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">50+</div>
                                <div class="stat-text">Маршрутов</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">1M+</div>
                                <div class="stat-text">Довольных клиентов</div>
                            </div>
                        </div>
                    </section>

                    <!-- Команда -->
                    <section class="team-section">
                        <h2 class="section-title">Наша команда</h2>
                        <div class="team-grid">
                            <div class="team-card">
                                <div class="team-photo">
                                    <i class="bi bi-person-circle"></i>
                                </div>
                                <h3>Иванов Алексей</h3>
                                <p>Генеральный директор</p>
                                <p>Основатель компании с 20-летним опытом в транспортной отрасли</p>
                            </div>
                            <div class="team-card">
                                <div class="team-photo">
                                    <i class="bi bi-person-circle"></i>
                                </div>
                                <h3>Петрова Мария</h3>
                                <p>Директор по развитию</p>
                                <p>Отвечает за расширение маршрутной сети и партнерские программы</p>
                            </div>
                            <div class="team-card">
                                <div class="team-photo">
                                    <i class="bi bi-person-circle"></i>
                                </div>
                                <h3>Сидоров Дмитрий</h3>
                                <p>Начальник автопарка</p>
                                <p>Контролирует техническое состояние и обслуживание автобусов</p>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- Правая колонка - боковая панель -->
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

                    <!-- Партнеры с логотипами -->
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

                    <!-- Спецпредложения с картинками автобусов -->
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

                    <!-- Отзывы клиентов -->
                    <div class="sidebar-widget">
                        <h3 class="widget-title">Отзывы клиентов</h3>
                        <div class="reviews-grid">
                            <div class="review-card">
                                <div class="review-text">"Отличный сервис, комфортные автобусы и вежливые водители. Рекомендую!"</div>
                                <div class="review-author">- Иван Петров</div>
                            </div>
                            <div class="review-card">
                                <div class="review-text">"Пользуюсь услугами компании регулярно. Всегда вовремя и комфортно."</div>
                                <div class="review-author">- Мария Сидорова</div>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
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
                        <li><a href="payment-terms.php"><i class="bi bi-chevron-right"></i>Условия оплаты</a></li>
                        <li><a href="confidentiality.php"><i class="bi bi-chevron-right"></i>Конфиденциальность</a></li>
                        <li><a href="agreement.php"><i class="bi bi-chevron-right"></i>Пользовательское соглашение</a></li>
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
        // Подсветка активной страницы в меню
        const currentPage = window.location.pathname.split('/').pop();
        document.querySelectorAll('.nav-link').forEach(link => {
            if (link.getAttribute('href') === currentPage) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });

        // Обработка формы поиска
        const searchForm = document.getElementById('searchForm');
        if (searchForm) {
            searchForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const searchQuery = this.querySelector('.search-input').value;
                if (searchQuery.trim() !== '') {
                    alert(`Поиск: ${searchQuery}`);
                    // В реальном проекте здесь будет переход на страницу поиска
                }
            });
        }
    </script>
</body>
</html>
