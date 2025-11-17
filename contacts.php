<?php
require_once __DIR__ . '/db.php';

// текущий пользователь из сессии (если залогинен)
$currentUser = $_SESSION['user'] ?? null;

// --- Обработка формы "Напишите нам" ---
$contactErrors = [];
$contactSuccess = '';

$name        = '';
$email       = '';
$subject     = '';
$messageText = '';

// если был redirect после успешной отправки (?success=1) — показываем сообщение
if (isset($_GET['success']) && $_GET['success'] == '1') {
    $contactSuccess = 'Спасибо! Ваше сообщение отправлено.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $subject     = trim($_POST['subject'] ?? '');
    $messageText = trim($_POST['message'] ?? '');

    // Проверки
    if ($name === '') {
        $contactErrors[] = 'Введите ваше имя.';
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $contactErrors[] = 'Введите корректный email.';
    }

    if ($subject === '') {
        $contactErrors[] = 'Введите тему сообщения.';
    }

    if ($messageText === '') {
        $contactErrors[] = 'Введите текст сообщения.';
    }

    // Если ошибок нет — пробуем сохранить в БД
    if (empty($contactErrors)) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO contact_messages (username, name, email, subject, message)
                VALUES (:username, :name, :email, :subject, :message)
            ");

            $stmt->execute([
                ':username' => $currentUser ?: null,
                ':name'     => $name,
                ':email'    => $email,
                ':subject'  => $subject,
                ':message'  => $messageText,
            ]);

            // ВАЖНО: PRG-паттерн — перенаправление, чтобы не было повторной отправки при F5
            header('Location: contacts.php?success=1');
            exit;

        } catch (PDOException $e) {
            // Если при сохранении в БД произошла ошибка — показываем её пользователю
            $contactErrors[] = 'Произошла ошибка при сохранении сообщения. Попробуйте позже.';
            // Для отладки можно временно раскомментировать:
            // $contactErrors[] = $e->getMessage();
        }
    }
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
    <link rel="stylesheet" href="styles/contacts.css">
    
    <title>Контакты — Автобусная компания «Столичная»</title>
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
                        <a class="nav-link active" href="contacts.php">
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
    <div class="main-container contacts-page">
        <!-- Левая колонка - основной контент -->
        <div class="content-area">
            <!-- Герой-секция контактов -->
            <section class="contacts-hero">
                <div class="hero-overlay">
                    <div class="hero-content">
                        <h1 class="hero-title">Свяжитесь с нами</h1>
                        <p class="hero-subtitle">Мы всегда готовы ответить на ваши вопросы и помочь с выбором автобуса</p>
                    </div>
                </div>
            </section>

            <!-- Контактная информация -->
            <section class="contact-info-section">
                <h2 class="section-title">
                    <i class="bi bi-telephone"></i>Контактная информация
                </h2>
                <div class="contact-cards">
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="bi bi-telephone"></i>
                        </div>
                        <h3>Телефон</h3>
                        <p>+7 (495) 123-45-67</p>
                        <span class="contact-note">Ежедневно с 8:00 до 22:00</span>
                    </div>
                    
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <h3>Email</h3>
                        <p>info@stolichnaya-bus.ru</p>
                        <span class="contact-note">Ответим в течение 2 часов</span>
                    </div>
                    
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <h3>Адрес</h3>
                        <p>г. Москва, Котельники, микрорайон Опытное Поле, 9Б</p>
                        <span class="contact-note">Пн-Пт с 9:00 до 18:00</span>
                    </div>

                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="bi bi-clock"></i>
                        </div>
                        <h3>Режим работы</h3>
                        <p>Пн-Вс: 8:00 - 22:00</p>
                        <span class="contact-note">Колл-центр работает без выходных</span>
                    </div>
                </div>

                <!-- Дополнительная информация -->
                <div class="additional-info">
                    <h3><i class="bi bi-info-circle"></i> Дополнительная информация</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <h4>Экстренная связь</h4>
                            <p>+7 (495) 987-65-43</p>
                            <span>Круглосуточно для экстренных случаев</span>
                        </div>
                        <div class="info-item">
                            <h4>Техническая поддержка</h4>
                            <p>support@stolichnaya-bus.ru</p>
                            <span>По вопросам работы сайта и приложения</span>
                        </div>
                        <div class="info-item">
                            <h4>Для партнёров</h4>
                            <p>partners@stolichnaya-bus.ru</p>
                            <span>По вопросам сотрудничества</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Карта -->
            <section class="map-section">
                <h2 class="section-title">
                    <i class="bi bi-map"></i>Мы на карте
                </h2>
                <div class="map-container">
                    <div style="position:relative;overflow:hidden;border-radius:15px;height:100%;">
                        <iframe src="https://yandex.com/map-widget/v1/?ll=37.861509%2C55.672470&mode=poi&poi%5Bpoint%5D=37.861242%2C55.672727&poi%5Buri%5D=ymapsbm1%3A%2F%2Forg%3Foid%3D159751677598&z=20" 
                                width="100%" height="100%" frameborder="0" allowfullscreen="true" style="border-radius:15px;">
                        </iframe>
                    </div>
                </div>
            </section>

            <!-- Форма обратной связи -->
            <section class="contact-form-section">
                <h2 class="section-title">
                    <i class="bi bi-chat-dots"></i>Напишите нам
                </h2>

                <?php if (!empty($contactErrors)): ?>
                    <div class="alert alert-danger contact-alert">
                        <ul class="mb-0">
                            <?php foreach ($contactErrors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php elseif ($contactSuccess): ?>
                    <div class="alert alert-success contact-alert" id="success-alert">
                        <?= htmlspecialchars($contactSuccess) ?>
                    </div>
                <?php endif; ?>

                <form class="contact-form" action="contacts.php" method="post">
                    <div class="form-group">
                        <input
                            type="text"
                            id="name"
                            name="name"
                            placeholder="Ваше имя"
                            value="<?= htmlspecialchars($name) ?>"
                            required
                        >
                    </div>
                    <div class="form-group">
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Ваш email"
                            value="<?= htmlspecialchars($email) ?>"
                            required
                        >
                    </div>
                    <div class="form-group">
                        <input
                            type="text"
                            id="subject"
                            name="subject"
                            placeholder="Тема сообщения"
                            value="<?= htmlspecialchars($subject) ?>"
                            required
                        >
                    </div>
                    <div class="form-group">
                        <textarea
                            id="message"
                            name="message"
                            rows="6"
                            placeholder="Текст сообщения"
                            required
                        ><?= htmlspecialchars($messageText) ?></textarea>
                    </div>
                    <button type="submit" class="btn-submit">
                        <i class="bi bi-send"></i>Отправить сообщение
                    </button>
                </form>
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
                    <p>&copy; 2004-2025 Автобусная компания «Столичная». Все права защищены.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Скрипты -->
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

        // Обработка поиска
        const searchForm = document.getElementById('searchForm');
        if (searchForm) {
            searchForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const query = this.querySelector('.search-input').value.trim();
                if (query) {
                    alert(`Выполняется поиск: "${query}"`);
                    // В реальном проекте здесь будет переход на страницу поиска
                }
            });
        }

        // Убираем сообщение об успешной отправке через 5 секунд
        const successAlert = document.getElementById('success-alert');
        if (successAlert) {
            setTimeout(() => {
                successAlert.remove();
            }, 5000);
        }

        // Обработку формы обратной связи делает PHP,
        // JS не перехватывает submit для .contact-form.
    </script>
</body>
</html>
