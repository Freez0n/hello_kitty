<?php
// config.php - ПОДКЛЮЧЕНИЕ К MYSQL
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Параметры подключения к вашей базе данных
$db_host = '127.0.0.1';
$db_port = '3306';
$db_name = 'auth_project';
$db_user = 'root';
$db_pass = '123456789'; // Ваш пароль от MySQL
$db_charset = 'utf8mb4';

// Создаем DSN строку для подключения
$dsn = "mysql:host=$db_host;port=$db_port;dbname=$db_name;charset=$db_charset";

// Настройки PDO
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

// Подключение к базе данных
try {
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);

} catch (PDOException $e) {
    die("❌ Ошибка подключения к БД: " . $e->getMessage());
}

// Функции авторизации
function checkAuth() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php');
        exit;
    }
    return true;
}

function getUserInfo() {
    if (isset($_SESSION['user_id'])) {
        return [
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'email' => $_SESSION['email']
        ];
    }
    return null;
}
?>