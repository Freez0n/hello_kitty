<?php
// test_mysql_connection.php
require_once 'config.php';

echo "<h2>🔗 Проверка подключения к MySQL</h2>";

try {
    // Проверяем подключение
    $stmt = $pdo->query("SELECT 1");
    echo "<p style='color: green;'>✅ Подключение к MySQL успешно!</p>";

    // Проверяем таблицу users
    $stmt = $pdo->query("SELECT * FROM users");
    $users = $stmt->fetchAll();

    echo "<h3>Пользователи в базе:</h3>";
    if ($users) {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background: #ffb6c1;'><th>ID</th><th>Username</th><th>Email</th><th>Created</th></tr>";

        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>{$user['id']}</td>";
            echo "<td>{$user['username']}</td>";
            echo "<td>{$user['email']}</td>";
            echo "<td>{$user['created_at']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Пользователи не найдены</p>";
    }

} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Ошибка: " . $e->getMessage() . "</p>";
}
?>