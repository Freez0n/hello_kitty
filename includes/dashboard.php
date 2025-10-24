<?php
// dashboard.php
require_once 'config.php';
checkAuth();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель управления - Hello Kitty Store</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Comic Sans MS', cursive, sans-serif;
        }
        body {
            background: #ffe6f0;
            color: #8b008b;
            min-height: 100vh;
            padding: 20px;
        }
        .dashboard-container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(255, 105, 180, 0.3);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 4px dotted #ff69b4;
        }
        .welcome {
            color: #ff1493;
            font-size: 2.5rem;
            text-shadow: 3px 3px 0 #ffb6c1;
        }
        .logout-btn {
            background: #ff1493;
            color: white;
            border: 3px solid white;
            padding: 12px 25px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 1.1rem;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }
        .logout-btn:hover {
            background: #c71585;
            transform: scale(1.05);
        }
        .back-btn {
            background: #ff69b4;
            color: white;
            padding: 10px 20px;
            border-radius: 20px;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        .back-btn:hover {
            background: #ff1493;
        }
        .user-card {
            background: #ffb6c1;
            padding: 20px;
            margin: 15px 0;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(255, 105, 180, 0.3);
            border: 4px solid white;
        }
        .user-info strong {
            color: #c71585;
            font-size: 1.3rem;
        }
        .user-info div {
            margin: 5px 0;
            color: #8b008b;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="header">
            <h1 class="welcome">Добро пожаловать, <?php echo htmlspecialchars($_SESSION['username']); ?>! 🎀</h1>
            <a href="logout.php" class="logout-btn">Выйти</a>
        </div>

        <a href="index.php" class="back-btn">← Вернуться в магазин</a>

        <h2 style="color: #ff1493; margin: 20px 0;">Зарегистрированные пользователи</h2>

        <?php
        try {
            $stmt = $pdo->query('SELECT id, email, username, created_at FROM users ORDER BY created_at DESC');
            $users = $stmt->fetchAll();

            if ($users) {
                foreach ($users as $user) {
                    echo '
                    <div class="user-card">
                        <div class="user-info">
                            <strong>👤 ' . htmlspecialchars($user['username']) . '</strong>
                            <div>📧 ' . htmlspecialchars($user['email']) . '</div>
                            <div>📅 Зарегистрирован: ' . date('d.m.Y H:i', strtotime($user['created_at'])) . '</div>
                        </div>
                        <div style="margin-top: 10px; color: #c71585;">ID: ' . $user['id'] . '</div>
                    </div>';
                }
            } else {
                echo '<p>Пользователи не найдены</p>';
            }
        } catch (Exception $e) {
            echo '<p>Ошибка при загрузке пользователей: ' . $e->getMessage() . '</p>';
        }
        ?>
    </div>
</body>
</html>