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
    <link rel="stylesheet" href="styles/partners.css">
    
    <title>Партнёрам — Автобусная компания «Столичная»</title>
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
                        <a class="nav-link" href="about.php">
                            <i class="bi bi-info-circle"></i>О нас
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="partners.php">
                            <i class="bi bi-handshake"></i>Партнёрам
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
    <div class="main-container partners-page">
        <div class="content-area">
            <!-- Герой-секция партнеров -->
            <section class="partners-hero">
                <div class="hero-content">
                    <h1 class="hero-title">Партнёрам</h1>
                    <p class="hero-subtitle">Строим долгосрочные и взаимовыгодные отношения</p>
                </div>
            </section>

            <!-- Основной контент с боковой панелью -->
            <div class="partners-main-content">
                <!-- Левая колонка - основной контент -->
                <div class="partners-content-left">
                    <!-- Сотрудничество -->
                    <section class="partners-content-section">
                        <h2 class="section-title" id="cooperation">
                            <i class="bi bi-people"></i>Сотрудничество
                        </h2>
                        <p class="partners-text">
                            Автобусная компания «Столичная» предлагает взаимовыгодные условия сотрудничества для туристических
                            агентств, корпоративных клиентов, организаторов мероприятий и транспортных компаний.
                        </p>
                        
                        <div class="cooperation-grid">
                            <div class="cooperation-card">
                                <div class="cooperation-icon">
                                    <i class="bi bi-briefcase"></i>
                                </div>
                                <h3>Туристические агентства</h3>
                                <p>Экскурсионные перевозки</p>
                                <ul class="benefits-list">
                                    <li>Специальные тарифы</li>
                                    <li>Приоритетное бронирование</li>
                                </ul>
                            </div>
                            
                            <div class="cooperation-card">
                                <div class="cooperation-icon">
                                    <i class="bi bi-building"></i>
                                </div>
                                <h3>Корпоративные клиенты</h3>
                                <p>Трансферы сотрудников</p>
                                <ul class="benefits-list">
                                    <li>Гибкая система скидок</li>
                                    <li>Индивидуальный подход</li>
                                </ul>
                            </div>
                            
                            <div class="cooperation-card">
                                <div class="cooperation-icon">
                                    <i class="bi bi-calendar-event"></i>
                                </div>
                                <h3>Организаторы мероприятий</h3>
                                <p>Трансферы гостей</p>
                                <ul class="benefits-list">
                                    <li>Разработка специальных маршрутов</li>
                                    <li>Полное сопровождение</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="partnership-note">
                            <p>Мы ценим долгосрочное и взаимовыгодное партнёрство.</p>
                        </div>
                    </section>

                    <!-- Преимущества -->
                    <section class="partners-content-section">
                        <h2 class="section-title" id="advantages">
                            <i class="bi bi-award"></i>Преимущества работы с нами
                        </h2>
                        
                        <div class="advantages-grid">
                            <div class="advantage-item">
                                <div class="advantage-header">
                                    <div class="advantage-icon">
                                        <i class="bi bi-bus-front"></i>
                                    </div>
                                    <h3>Современный автопарк</h3>
                                </div>
                                <p>50+ автобусов различных классов.</p>
                            </div>
                            
                            <div class="advantage-item">
                                <div class="advantage-header">
                                    <div class="advantage-icon">
                                        <i class="bi bi-person-check"></i>
                                    </div>
                                    <h3>Опытные водители</h3>
                                </div>
                                <p>Стаж вождения от 5 лет.</p>
                            </div>
                            
                            <div class="advantage-item">
                                <div class="advantage-header">
                                    <div class="advantage-icon">
                                        <i class="bi bi-file-earmark-check"></i>
                                    </div>
                                    <h3>Лицензии и сертификаты</h3>
                                </div>
                                <p>Полный пакет документов.</p>
                            </div>
                            
                            <div class="advantage-item">
                                <div class="advantage-header">
                                    <div class="advantage-icon">
                                        <i class="bi bi-shield-check"></i>
                                    </div>
                                    <h3>Страхование ответственности</h3>
                                </div>
                                <p>До 10 млн рублей.</p>
                            </div>
                            
                            <div class="advantage-item">
                                <div class="advantage-header">
                                    <div class="advantage-icon">
                                        <i class="bi bi-headset"></i>
                                    </div>
                                    <h3>Круглосуточная поддержка</h3>
                                </div>
                                <p>24/7 для партнёров.</p>
                            </div>
                            
                            <div class="advantage-item">
                                <div class="advantage-header">
                                    <div class="advantage-icon">
                                        <i class="bi bi-tools"></i>
                                    </div>
                                    <h3>Техническое обслуживание</h3>
                                </div>
                                <p>Ежедневный контроль.</p>
                            </div>
                        </div>
                    </section>

                    <!-- Условия сотрудничества -->
                    <section class="partners-content-section">
                        <h2 class="section-title" id="conditions">
                            <i class="bi bi-file-earmark-text"></i>Условия сотрудничества
                        </h2>
                        
                        <div class="conditions-grid">
                            <div class="condition-card">
                                <div class="condition-icon">
                                    <i class="bi bi-clock"></i>
                                </div>
                                <h4>Минимальный заказ</h4>
                                <p>от 3 часов</p>
                            </div>
                            
                            <div class="condition-card">
                                <div class="condition-icon">
                                    <i class="bi bi-percent"></i>
                                </div>
                                <h4>Система скидок</h4>
                                <p>от объёма перевозок</p>
                            </div>
                            
                            <div class="condition-card">
                                <div class="condition-icon">
                                    <i class="bi bi-credit-card"></i>
                                </div>
                                <h4>Формы оплаты</h4>
                                <p>Безналичный расчёт</p>
                            </div>
                            
                            <div class="condition-card">
                                <div class="condition-icon">
                                    <i class="bi bi-calendar-check"></i>
                                </div>
                                <h4>Отсрочка платежа</h4>
                                <p>Для постоянных партнёров</p>
                            </div>
                            
                            <div class="condition-card">
                                <div class="condition-icon">
                                    <i class="bi bi-file-earmark"></i>
                                </div>
                                <h4>Договор</h4>
                                <p>Типовой / индивидуальный</p>
                            </div>
                            
                            <div class="condition-card">
                                <div class="condition-icon">
                                    <i class="bi bi-folder-check"></i>
                                </div>
                                <h4>Отчётные документы</h4>
                                <p>Полный пакет</p>
                            </div>
                        </div>
                        
                        <div class="partnership-note">
                            <p>Готовы обсудить индивидуальные условия сотрудничества.</p>
                        </div>
                    </section>

                    <!-- Стать партнёром -->
                    <section class="partners-contact-section">
                        <h2 class="section-title">
                            <i class="bi bi-telephone"></i>Стать партнёром
                        </h2>
                        <p class="partners-text">
                            Для обсуждения условий сотрудничества свяжитесь с нашим отделом по работе с партнёрами:
                        </p>
                        
                        <div class="contact-info">
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="bi bi-phone"></i>
                                </div>
                                <div class="contact-details">
                                    <h4>Телефон</h4>
                                    <p>+7 (495) 234-56-78</p>
                                </div>
                            </div>
                            
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="bi bi-envelope"></i>
                                </div>
                                <div class="contact-details">
                                    <h4>Email</h4>
                                    <p>partners@stolichnaya-bus.ru</p>
                                </div>
                            </div>
                            
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="bi bi-clock"></i>
                                </div>
                                <div class="contact-details">
                                    <h4>Режим работы</h4>
                                    <p>Пн–Пт: 9:00 – 18:00</p>
                                </div>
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

                    <!-- Партнёры с логотипами -->
                    <div class="sidebar-widget">
                        <h3 class="widget-title">Наши партнёры</h3>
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
                const searchQuery = this.querySelector('.search-input').value.trim();
                if (searchQuery) {
                    alert(`Поиск: ${searchQuery}`);
                    // здесь могла бы быть реальная страница поиска
                }
            });
        }
    </script>
</body>
</html>
