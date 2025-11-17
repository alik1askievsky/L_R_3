<?php
// auth/logout.php — выход пользователя

require_once __DIR__ . '/../db.php'; // здесь уже есть session_start()

// очищаем данные сессии
$_SESSION = [];

// уничтожаем саму сессию
if (session_status() === PHP_SESSION_ACTIVE) {
    session_destroy();
}

// на всякий случай чистим cookie сессии
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// перенаправляем на главную страницу
header('Location: ../index.php');
exit;
