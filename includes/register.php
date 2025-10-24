<?php
// register.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Метод не поддерживается']);
    exit;
}

require_once 'config.php';

$input = json_decode(file_get_contents('php://input'), true);

$email = isset($input['email']) ? trim($input['email']) : '';
$username = isset($input['username']) ? trim($input['username']) : '';
$password = isset($input['password']) ? $input['password'] : '';
$confirm = isset($input['confirm']) ? $input['confirm'] : '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Неверный email']);
    exit;
}
if (strlen($username) < 3 || strlen($username) > 200) {
    echo json_encode(['success' => false, 'message' => 'Логин должен быть от 3 до 200 символов']);
    exit;
}
if (strlen($password) < 6) {
    echo json_encode(['success' => false, 'message' => 'Пароль должен быть не менее 6 символов']);
    exit;
}
if ($password !== $confirm) {
    echo json_encode(['success' => false, 'message' => 'Пароли не совпадают']);
    exit;
}

try {
    $stmt = $pdo->prepare('SELECT id, email, username FROM users WHERE email = :email OR username = :username LIMIT 1');
    $stmt->execute(['email' => $email, 'username' => $username]);
    $existing = $stmt->fetch();

    if ($existing) {
        if ($existing['email'] === $email) {
            echo json_encode(['success' => false, 'message' => 'Email уже занят']);
            exit;
        }
        if ($existing['username'] === $username) {
            echo json_encode(['success' => false, 'message' => 'Логин уже занят']);
            exit;
        }
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $insert = $pdo->prepare('INSERT INTO users (email, username, password_hash) VALUES (:email, :username, :hash)');
    $insert->execute(['email' => $email, 'username' => $username, 'hash' => $hash]);

    echo json_encode(['success' => true, 'message' => 'Успешная регистрация']);
    exit;
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Ошибка сервера: ' . $e->getMessage()]);
    exit;
}
?>