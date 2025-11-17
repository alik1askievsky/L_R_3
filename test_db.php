<?php
require_once __DIR__ . '/db.php';

echo "<pre>";

// Пробуем сделать простой запрос
try {
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll();

    echo "Подключение к БД УСПЕШНО ✅\n\n";
    echo "Найдены таблицы:\n";
    foreach ($tables as $row) {
        // В MySQL результат SHOW TABLES — массив с одним значением в строке
        echo "- " . reset($row) . "\n";
    }
} catch (PDOException $e) {
    echo "Ошибка при выполнении запроса: " . $e->getMessage();
}
