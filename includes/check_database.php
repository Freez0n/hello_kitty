<?php
// check_database.php
echo "<h2>🔍 Проверка подключения к базе данных</h2>";

$configs = [
    [
        'host' => '127.0.0.1',
        'port' => '3306',
        'user' => 'root',
        'pass' => '123456789',
        'db'   => 'auth_project'
    ],
    [
        'host' => 'localhost',
        'port' => '3306',
        'user' => 'root',
        'pass' => '',
        'db'   => 'auth_project'
    ]
];

foreach ($configs as $config) {
    echo "<h3>Проверка подключения с параметрами:</h3>";
    echo "Хост: {$config['host']}:{$config['port']}<br>";
    echo "Пользователь: {$config['user']}<br>";
    echo "База: {$config['db']}<br>";

    try {
        $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['db']};charset=utf8mb4";
        $pdo = new PDO($dsn, $config['user'], $config['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        echo "<p style='color: green;'>✅ Успешное подключение!</p>";

        // Проверяем таблицы
        $stmt = $pdo->query("SHOW TABLES");
        $tables = $stmt->fetchAll();

        echo "<p>Таблицы в базе:</p>";
        foreach ($tables as $table) {
            echo "- " . $table['Tables_in_' . $config['db']] . "<br>";
        }

        break; // Используем первую успешную конфигурацию

    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Ошибка: " . $e->getMessage() . "</p>";
    }
    echo "<hr>";
}
?>