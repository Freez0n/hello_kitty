# 🎀 Hello Kitty Store

**Hello Kitty Store** — это  веб-магазин созданный исключительно в учебных целях в стиле Hello Kitty.

---

## 🛠️ Используемые технологии

### Backend
- **PHP 8+** — обработка форм, сессии, работа с базой данных  
- **MySQL** — хранение пользователей 

### Frontend
- **HTML5 + CSS3** — семантичная разметка и стилизация  
- **Vanilla JavaScript** — динамическая корзина, фильтрация товаров  
- **CSS-анимации** — парение, вращение, частицы, блики, пульсация, мерцание

---

## 📦 Основной функционал

- Регистрация и вход (по email или логину)  
-  Хеширование паролей через `password_hash()`  
- Корзина с возможностью изменения количества и удаления товаров  
-  Фильтрация товаров по категориям: игрушки, одежда, аксессуары, канцелярия  
---
##  Как запустить локально

### Требования 
- **PHP 8.0+** с расширением `pdo_mysql`  
- **MySQL 5.7+**

### Пошаговая инструкция

1. **Клонируйте репозиторий**
   ```bash
   git clone https://github.com/Freez0n/hello_kitty.git
   cd hello_kitty
   ```

2. **Создайте базу данных**
   Выполните в MySQL команду или использовав дамб [Dump.sql](https://github.com/Freez0n/hello_kitty/blob/main/includes/Dump.sql "Dump.sql") :
   ```sql
   CREATE DATABASE auth_project CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. **Создайте таблицу `users` (если не использовали дамб)** 
   ```sql
   CREATE TABLE `users` (
     `id` int unsigned NOT NULL AUTO_INCREMENT,
     `email` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
     `username` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
     `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
     `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
     PRIMARY KEY (`id`),
     UNIQUE KEY `email` (`email`),
     UNIQUE KEY `username` (`username`)
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
   ```

4. **Настройте подключение к БД**
   Отредактируйте файл `config.php`:
   ```php
   $db_host = '127.0.0.1';
   $db_port = '3306';
   $db_name = 'auth_project';
   $db_user = 'root';
   $db_pass = 'ваш_пароль_mysql'; // ← замените на свой
   ```
5. **Запустите сервер с помощью команды в PowerShell**
	 ```
	php -S localhost:8000
	 ```
6. **Откройте в браузере**
   ```
   http://localhost:8000/
   ```

---
