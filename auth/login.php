<?php
require_once __DIR__ . '/../db.php';

$errors = [];
$login = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login    = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($login === '' || $password === '') {
        $errors[] = 'Введите логин (или email) и пароль.';
    } else {
        // Ищем по username ИЛИ по email
        $stmt = $pdo->prepare("
            SELECT * FROM users
            WHERE username = :l OR email = :l
            LIMIT 1
        ");
        $stmt->execute(['l' => $login]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $errors[] = 'Неверный логин/email или пароль.';
        } else {
            // Успешный вход
            $_SESSION['user'] = $user['username'];
            header('Location: ../index.php');
            exit;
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
    <link rel="stylesheet" href="../styles/header.css">
    <link rel="stylesheet" href="../styles/index.css">
    <link rel="stylesheet" href="../styles/footer.css">
    <link rel="stylesheet" href="../styles/auth.css"><!-- добавили -->

    <title>Вход — Автобусная компания «Столичная»</title>
</head>
<body>
    <!-- Хедер как на основной странице -->
    <header class="custom-header">
        <div class="header-container">
            <!-- Логотип слева -->
            <a href="../index.php" class="logo-container">
                <img src="../images/log.jpg" alt="Логотип" class="logo-img">
                <div class="company-name">
                    <h1>Автобусная компания</h1>
                    <div class="subtitle">«Столичная»</div>
                </div>
            </a>

            <!-- Главное меню по центру -->
            <nav class="main-nav">
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php">
                            <i class="bi bi-house-door"></i>Главная
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../catalog.php">
                            <i class="bi bi-bus-front"></i>Каталог
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../contacts.php">
                            <i class="bi bi-telephone"></i>Контакты
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../about.php">
                            <i class="bi bi-info-circle"></i>О нас
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../partners.php">
                            <i class="bi bi-handshake"></i>Партнерам
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Кнопки авторизации справа -->
            <div class="auth-buttons">
                <a href="login.php" class="btn-login-header active">
                    <i class="bi bi-box-arrow-in-right"></i>Войти
                </a>
                <a href="registration.php" class="btn-register-header">
                    <i class="bi bi-person-plus"></i>Регистрация
                </a>
            </div>
        </div>
    </header>

    <!-- Основной контент входа -->
    <div class="main-content">
        <div class="login-container">
            <div class="login-card">
                <!-- Левая часть с информацией -->
                <div class="login-left">
                    <div class="login-left-content">
                        <img src="../images/log.jpg" alt="Логотип" class="login-logo">
                        <h2>С возвращением!</h2>
                        <p>Войдите в свой аккаунт для доступа ко всем возможностям нашей автобусной компании</p>
                        
                        <ul class="benefits-list">
                            <li>
                                <i class="bi bi-check-circle"></i>
                                Быстрое бронирование билетов онлайн
                            </li>
                            <li>
                                <i class="bi bi-check-circle"></i>
                                История ваших поездок и скидки
                            </li>
                            <li>
                                <i class="bi bi-check-circle"></i>
                                Уведомления об акциях и специальных предложениях
                            </li>
                            <li>
                                <i class="bi bi-check-circle"></i>
                                Простой возврат и обмен билетов
                            </li>
                            <li>
                                <i class="bi bi-check-circle"></i>
                                Приоритетная поддержка 24/7
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Правая часть с формой -->
                <div class="login-right">
                    <div class="login-header">
                        <h2>Войдите в аккаунт</h2>
                        <p>Введите ваши данные для входа</p>
                    </div>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $err): ?>
                                <div><?php echo htmlspecialchars($err); ?></div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <form class="login-form" id="loginForm" method="post" action="login.php">
                        <div class="form-group-custom">
                            <label class="form-label-custom">Логин или Email *</label>
                            <input
                                type="text"
                                class="form-control form-control-custom"
                                id="username"
                                name="login"
                                placeholder="Введите логин или email"
                                value="<?php echo htmlspecialchars($login); ?>"
                                required
                            >
                        </div>

                        <div class="form-group-custom">
                            <label class="form-label-custom">Пароль *</label>
                            <input
                                type="password"
                                class="form-control form-control-custom"
                                id="password"
                                name="password"
                                placeholder="Введите пароль"
                                required
                            >
                        </div>

                        <div class="form-options">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember">
                                <label class="form-check-label" for="remember">Запомнить меня</label>
                            </div>
                            <a href="#" class="forgot-password">Забыли пароль?</a>
                        </div>

                        <button type="submit" class="btn btn-login">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Войти
                        </button>

                        <div class="registration-link">
                            Нет аккаунта? <a href="registration.php">Зарегистрируйтесь здесь</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Футер как на основной странице -->
    <footer class="footer-custom">
        <div class="footer-container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-logo">
                        <img src="../images/log.jpg" alt="Логотип" class="footer-logo-img">
                        <div>
                            <h4>Автобусная компания «Столичная»</h4>
                            <p>Комфортные перевозки по России с 2004 года</p>
                        </div>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h5><i class="bi bi-info-circle"></i> Информация</h5>
                    <ul class="footer-links">
                        <li><a href="../about.php"><i class="bi bi-chevron-right"></i>О нас</a></li>
                        <li><a href="../catalog.php"><i class="bi bi-chevron-right"></i>Услуги</a></li>
                        <li><a href="../contacts.php"><i class="bi bi-chevron-right"></i>Контакты</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h5><i class="bi bi-file-text"></i> Документы</h5>
                    <ul class="footer-links">
                        <li><a href="../refund.php"><i class="bi bi-chevron-right"></i>Условия возврата</a></li>
                        <li><a href="../payment-terms.php"><i class="bi bi-chevron-right"></i>Условия оплаты</a></li>
                        <li><a href="../confidentiality.php"><i class="bi bi-chevron-right"></i>Конфиденциальность</a></li>
                        <li><a href="../agreement.php"><i class="bi bi-chevron-right"></i>Пользовательское соглашение</a></li>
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

        // Добавляем активный класс кнопке входа в шапке
        const loginBtnHeader = document.querySelector('.btn-login-header');
        if (loginBtnHeader) {
            loginBtnHeader.classList.add('active');
        }
    </script>
</body>
</html>
