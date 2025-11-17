<?php
require_once __DIR__ . '/../db.php';

$errors = [];
$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name  = trim($_POST['last_name'] ?? '');
    $username   = trim($_POST['username'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $phone      = trim($_POST['phone'] ?? '');
    $password   = $_POST['password'] ?? '';
    $password2  = $_POST['password_confirm'] ?? '';
    $terms      = isset($_POST['terms']);

    // 1. Проверки
    if ($first_name === '' || $last_name === '' || $username === '' || $email === '' || $phone === '' || $password === '' || $password2 === '') {
        $errors[] = 'Заполните все обязательные поля.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Некорректный email.';
    }

    if ($password !== $password2) {
        $errors[] = 'Пароли не совпадают.';
    }

    if (strlen($password) < 6) {
        $errors[] = 'Пароль должен быть не менее 6 символов.';
    }

    if (!$terms) {
        $errors[] = 'Необходимо принять условия использования.';
    }

    // 2. Если ошибок нет — проверка уникальности и запись
    if (empty($errors)) {
        // Проверка уникальности логина и email
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :u OR email = :e");
        $stmt->execute(['u' => $username, 'e' => $email]);
        if ($stmt->fetch()) {
            $errors[] = 'Пользователь с таким логином или email уже существует.';
        } else {
            // Хеш пароля
            $hash = password_hash($password, PASSWORD_DEFAULT);

            // Минимальный вариант — храним username, email, password_hash
            $stmt = $pdo->prepare("
                INSERT INTO users (username, email, password_hash)
                VALUES (:u, :e, :p)
            ");

            $stmt->execute([
                'u' => $username,
                'e' => $email,
                'p' => $hash
            ]);

            $_SESSION['user'] = $username;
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
    <link rel="stylesheet" href="../styles/auth.css"><!-- общие стили логин/регистрация -->
    
    <title>Регистрация — Автобусная компания «Столичная»</title>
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
                <a href="login.php" class="btn-login-header">
                    <i class="bi bi-box-arrow-in-right"></i>Войти
                </a>
                <a href="registration.php" class="btn-register-header active">
                    <i class="bi bi-person-plus"></i>Регистрация
                </a>
            </div>
        </div>
    </header>

    <!-- Основной контент регистрации -->
    <div class="main-content">
        <div class="registration-container">
            <div class="registration-card">
                <!-- Левая часть с информацией -->
                <div class="registration-left">
                    <div class="registration-left-content">
                        <img src="../images/log.jpg" alt="Логотип" class="registration-logo">
                        <h2>Присоединяйтесь к нам</h2>
                        <p>Создайте аккаунт для доступа ко всем возможностям нашей автобусной компании</p>
                        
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
                <div class="registration-right">
                    <div class="registration-header">
                        <h2>Создайте аккаунт</h2>
                        <p>Заполните форму ниже для регистрации</p>
                    </div>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $err): ?>
                                <div><?php echo htmlspecialchars($err); ?></div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <form class="registration-form" id="registrationForm" method="post" action="registration.php">
                        <div class="form-row">
                            <div class="form-group-custom">
                                <label class="form-label-custom">Имя *</label>
                                <input
                                    type="text"
                                    class="form-control form-control-custom"
                                    name="first_name"
                                    placeholder="Введите ваше имя"
                                    required
                                >
                            </div>
                            <div class="form-group-custom">
                                <label class="form-label-custom">Фамилия *</label>
                                <input
                                    type="text"
                                    class="form-control form-control-custom"
                                    name="last_name"
                                    placeholder="Введите вашу фамилию"
                                    required
                                >
                            </div>
                        </div>

                        <div class="form-group-custom">
                            <label class="form-label-custom">Email *</label>
                            <input
                                type="email"
                                class="form-control form-control-custom"
                                name="email"
                                placeholder="example@mail.com"
                                value="<?php echo htmlspecialchars($email); ?>"
                                required
                            >
                        </div>

                        <div class="form-group-custom">
                            <label class="form-label-custom">Телефон *</label>
                            <input
                                type="tel"
                                class="form-control form-control-custom"
                                id="phone"
                                name="phone"
                                placeholder="+7 (XXX) XXX-XX-XX"
                                required
                            >
                        </div>

                        <div class="form-group-custom">
                            <label class="form-label-custom">Логин *</label>
                            <input
                                type="text"
                                class="form-control form-control-custom"
                                name="username"
                                placeholder="Придумайте логин"
                                value="<?php echo htmlspecialchars($username); ?>"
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
                                placeholder="Создайте пароль"
                                required
                            >
                            <div class="password-strength">
                                <div class="strength-bar" id="password-strength-bar"></div>
                            </div>
                            <small class="password-hint">Минимум 6 символов, лучше с цифрами и буквами</small>
                        </div>

                        <div class="form-group-custom">
                            <label class="form-label-custom">Подтверждение пароля *</label>
                            <input
                                type="password"
                                class="form-control form-control-custom"
                                id="confirmPassword"
                                name="password_confirm"
                                placeholder="Повторите пароль"
                                required
                            >
                            <div class="error-message" id="password-error">Пароли не совпадают</div>
                        </div>

                        <div class="terms-check">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                                <label class="form-check-label" for="terms">
                                    Я соглашаюсь с <a href="../agreement.php" class="text-orange">условиями использования</a> и <a href="../confidentiality.php" class="text-orange">политикой конфиденциальности</a>
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-register">
                            <i class="bi bi-person-plus me-2"></i>Зарегистрироваться
                        </button>

                        <div class="login-link">
                            Уже есть аккаунт? <a href="login.php">Войдите здесь</a>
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
        // Проверка сложности пароля
        document.getElementById('password').addEventListener('input', function(e) {
            const password = e.target.value;
            const strengthBar = document.getElementById('password-strength-bar');
            let strength = 0;
            
            if (password.length >= 6) strength += 25;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength += 25;
            if (password.match(/\d/)) strength += 25;
            if (password.match(/[^a-zA-Z\d]/)) strength += 25;
            
            strengthBar.className = 'strength-bar';
            if (strength <= 25) {
                strengthBar.classList.add('strength-weak');
            } else if (strength <= 50) {
                strengthBar.classList.add('strength-medium');
            } else if (strength <= 75) {
                strengthBar.classList.add('strength-strong');
            } else {
                strengthBar.classList.add('strength-very-strong');
            }
        });

        // Проверка совпадения паролей (только визуально, бекенд всё равно проверит)
        document.getElementById('confirmPassword').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmPassword = this.value;
            const errorElement = document.getElementById('password-error');
            
            if (password !== confirmPassword && confirmPassword !== '') {
                this.classList.add('error');
                errorElement.style.display = 'block';
            } else {
                this.classList.remove('error');
                errorElement.style.display = 'none';
            }
        });

        // Маска для телефона
        document.getElementById('phone').addEventListener('input', function(e) {
            let x = e.target.value.replace(/\D/g, '').match(/(\d{0,1})(\d{0,3})(\d{0,3})(\d{0,2})(\d{0,2})/);
            e.target.value = !x[2] ? '+7' : '+7 (' + x[2] + (x[3] ? ') ' + x[3] : '') + (x[4] ? '-' + x[4] : '') + (x[5] ? '-' + x[5] : '');
        });

        // Подсветка активной страницы в меню
        const currentPage = window.location.pathname.split('/').pop();
        document.querySelectorAll('.nav-link').forEach(link => {
            if (link.getAttribute('href') === currentPage) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });
    </script>
</body>
</html>
