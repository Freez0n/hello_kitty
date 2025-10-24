<?php
// login.php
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

$login = isset($input['login']) ? trim($input['login']) : '';
$password = isset($input['password']) ? $input['password'] : '';

if ($login === '' || $password === '') {
    echo json_encode(['success' => false, 'message' => 'Заполните все поля']);
    exit;
}

try {
    $stmt = $pdo->prepare(
        'SELECT id, email, username, password_hash
         FROM users
         WHERE email = :email OR username = :username
         LIMIT 1'
    );
    $stmt->execute(['email' => $login, 'username' => $login]);
    $user = $stmt->fetch();

    if (!$user) {
        echo json_encode(['success' => false, 'message' => 'Неверный логин или пароль']);
        exit;
    }

    if (!password_verify($password, $user['password_hash'])) {
        echo json_encode(['success' => false, 'message' => 'Неверный логин или пароль']);
        exit;
    }

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];

    echo json_encode(['success' => true, 'message' => 'Успешный вход']);
    exit;

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Ошибка сервера: ' . $e->getMessage()]);
    exit;
}
?>