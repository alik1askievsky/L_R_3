<?php
require_once __DIR__ . '/db.php';

// текущий пользователь из сессии (если залогинен)
$currentUser = $_SESSION['user'] ?? null;

// --- Простая проверка прав администратора ---
// Здесь можно указать логин, которому разрешён доступ
$allowedAdmins = ['admin', 'alik', 'Шапа', 'test']; // поменяй, если у тебя другой логин админа

if (!$currentUser || !in_array($currentUser, $allowedAdmins, true)) {
    http_response_code(403);
    echo '<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><title>Доступ запрещён</title></head><body>';
    echo '<h1>403 — Доступ запрещён</h1>';
    echo '<p>У вас нет прав для просмотра этой страницы.</p>';
    echo '<p><a href="index.php">На главную</a></p>';
    echo '</body></html>';
    exit;
}

// --- Получаем сообщения из БД ---
$messages = [];
$error = '';

try {
    $stmt = $pdo->query("
        SELECT id, username, name, email, subject, message, created_at
        FROM contact_messages
        ORDER BY created_at DESC
    ");
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = 'Ошибка при получении сообщений: ' . $e->getMessage();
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
    
    <title>Админ — Сообщения с формы контактов</title>

    <style>
        .admin-page {
            max-width: 1200px;
            margin: 30px auto 40px;
            padding: 0 20px 40px;
        }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        .admin-header h1 {
            font-size: 1.8rem;
            margin: 0;
        }
        .badge-username {
            font-size: 0.9rem;
        }
        .table-messages td.message-cell {
            max-width: 400px;
            white-space: pre-wrap;
            word-wrap: break-word;
        }
    </style>
</head>
<body>
    <!-- Хедер (как на остальных страницах) -->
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
                        <a class="nav-link" href="partners.php">
                            <i class="bi bi-handshake"></i>Партнёрам
                        </a>
                    </li>
                    <!-- Можно подсветить пункт "Админ" отдельно, если добавишь в меню -->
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

    <main class="admin-page">
        <div class="admin-header">
            <h1><i class="bi bi-envelope-paper"></i> Сообщения с формы обратной связи</h1>
            <span class="badge bg-primary badge-username">
                <i class="bi bi-shield-lock"></i> Админ: <?= htmlspecialchars($currentUser) ?>
            </span>
        </div>

        <p class="text-muted">
            Здесь отображаются все сообщения, отправленные через форму «Напишите нам» на странице контактов.
        </p>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if (!$messages): ?>
            <div class="alert alert-info mt-3">
                Сообщений пока нет.
            </div>
        <?php else: ?>
            <div class="table-responsive mt-3">
                <table class="table table-striped table-bordered align-middle table-messages">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">ID</th>
                            <th style="width: 140px;">От пользователя</th>
                            <th style="width: 180px;">Имя / Email</th>
                            <th>Тема</th>
                            <th style="width: 400px;">Сообщение</th>
                            <th style="width: 160px;">Дата / время</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $msg): ?>
                            <tr>
                                <td><?= (int)$msg['id'] ?></td>
                                <td>
                                    <?php if ($msg['username']): ?>
                                        <span class="badge bg-success">
                                            <i class="bi bi-person-badge"></i>
                                            <?= htmlspecialchars($msg['username']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">
                                            <i class="bi bi-person-x"></i>
                                            Гость
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div><strong><?= htmlspecialchars($msg['name']) ?></strong></div>
                                    <div class="text-muted" style="font-size: 0.9rem;">
                                        <?= htmlspecialchars($msg['email']) ?>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($msg['subject']) ?></td>
                                <td class="message-cell">
                                    <?= nl2br(htmlspecialchars($msg['message'])) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($msg['created_at']) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <div class="mt-3">
            <a href="contacts.php" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Вернуться на страницу контактов
            </a>
        </div>
    </main>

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
        // Подсветка активного пункта, если добавишь в меню ссылку на admin_messages.php
        const currentPage = window.location.pathname.split('/').pop();
        document.querySelectorAll('.nav-link').forEach(link => {
            if (link.getAttribute('href') === currentPage) {
                link.classList.add('active');
            }
        });
    </script>
</body>
</html>
