<?php
// index.php - УБИРАЕМ session_start() отсюда
require_once 'config.php';
$user = getUserInfo();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hello Kitty Store - Магазин розовых товаров</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Comic Sans MS', 'Marker Felt', fantasy, sans-serif;
        }

        body {
            background: #ffc0cb;
            color: #8b008b;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            border-bottom: 8px dotted #ff69b4;
            margin-bottom: 30px;
            background: #ffb6c1;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 10px 25px #ff1493;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo h1 {
            font-size: 2.8rem;
            text-shadow: 4px 4px 0 #ff69b4;
            color: #c71585;
            -webkit-text-stroke: 1px white;
        }

.logo-icon {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    box-shadow:
        0 0 0 4px #ff69b4,
        0 0 0 8px white,
        0 0 0 12px #ff1493;
    overflow: hidden;
    background: white;
    transition: all 0.3s ease;
    animation: gentlePulse 3s ease-in-out infinite;
}

@keyframes gentlePulse {
    0%, 100% {
        box-shadow:
            0 0 0 4px #ff69b4,
            0 0 0 8px white,
            0 0 0 12px #ff1493;
    }
    50% {
        box-shadow:
            0 0 0 4px #ff1493,
            0 0 0 8px white,
            0 0 0 12px #c71585;
    }
}

.logo-icon img {
    width: 90%;
    height: 90%;
    object-fit: cover;
    border-radius: 50%;
    border: 2px solid transparent;
}

.logo:hover .logo-icon {
    animation: none;
    transform: scale(1.1) rotate(5deg);
    box-shadow:
        0 0 0 4px #ff1493,
        0 0 0 8px white,
        0 0 0 12px #c71585;
}

        .header-controls {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .auth-btn {
            background: linear-gradient(45deg, #ff1493, #ff69b4);
            color: white;
            border: 5px solid white;
            padding: 15px 30px;
            font-size: 1.4rem;
            font-weight: bold;
            border-radius: 50px;
            cursor: pointer;
            box-shadow: 0 8px 20px #c71585, 0 0 0 3px #ff1493;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .auth-btn:hover {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 12px 25px #c71585, 0 0 0 5px #ff1493;
            background: linear-gradient(45deg, #ff69b4, #ff1493);
        }

        .cart-btn {
            background: white;
            color: #ff1493;
            border: 5px solid #ff69b4;
            padding: 15px 20px;
            font-size: 1.4rem;
            font-weight: bold;
            border-radius: 50px;
            cursor: pointer;
            box-shadow: 0 8px 20px #c71585;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .cart-btn:hover {
            transform: scale(1.1);
            background: #ff69b4;
            color: white;
        }

        .cart-count {
            background: #ff1493;
            color: white;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
            color: #c71585;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .logout-btn {
            background: #ff1493;
            color: white;
            border: 3px solid white;
            padding: 8px 15px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 1rem;
        }

        .logout-btn:hover {
            background: #c71585;
        }

        .hero {
            text-align: center;
            padding: 50px 0;
            margin-bottom: 40px;
            background: #ffb6c1;
            border-radius: 30px;
            border: 8px dotted white;
            box-shadow: 0 15px 30px #ff69b4;
        }

        .hero h2 {
            font-size: 3.5rem;
            margin-bottom: 25px;
            text-shadow: 5px 5px 0 #ff69b4;
            color: #c71585;
            -webkit-text-stroke: 2px white;
        }

        .hero p {
            font-size: 1.8rem;
            max-width: 900px;
            margin: 0 auto 40px;
            text-shadow: 3px 3px 0 #ffb6c1;
            color: #8b008b;
            font-weight: bold;
        }

        .categories {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }

        .category-btn {
            background: white;
            color: #ff1493;
            border: 4px solid #ff69b4;
            padding: 15px 25px;
            font-size: 1.3rem;
            font-weight: bold;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px #ff69b4;
        }

        .category-btn.active, .category-btn:hover {
            background: #ff69b4;
            color: white;
            transform: scale(1.05);
        }

        .products {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
            margin-bottom: 60px;
        }

        .product {
            background: #ffb6c1;
            padding: 25px;
            border-radius: 25px;
            text-align: center;
            border: 6px solid white;
            box-shadow: 0 15px 25px #ff69b4;
            transition: transform 0.4s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .product:hover {
            transform: translateY(-15px) scale(1.05);
            background: #ff69b4;
        }

        .product-image {
            width: 180px;
            height: 180px;
            background-color: white;
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            box-shadow: 0 10px 20px #ff1493, 0 0 0 8px #ff69b4;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .product h3 {
            font-size: 1.8rem;
            margin-bottom: 15px;
            text-shadow: 2px 2px 0 white;
            color: #c71585;
        }

        .product p {
            font-size: 1.2rem;
            color: #8b008b;
            margin-bottom: 15px;
        }

        .product-price {
            font-size: 1.6rem;
            font-weight: bold;
            color: #c71585;
            margin-bottom: 20px;
            text-shadow: 2px 2px 0 white;
        }

        .add-to-cart {
            background: white;
            color: #ff1493;
            border: none;
            padding: 12px 20px;
            font-size: 1.2rem;
            font-weight: bold;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px #ff69b4;
        }

        .add-to-cart:hover {
            background: #ff1493;
            color: white;
            transform: scale(1.05);
        }

        .cart-section {
            background: #ffb6c1;
            padding: 30px;
            border-radius: 25px;
            margin-bottom: 40px;
            border: 6px solid white;
            box-shadow: 0 15px 25px #ff69b4;
            display: none;
        }

        .cart-section h2 {
            font-size: 2.5rem;
            margin-bottom: 25px;
            text-shadow: 3px 3px 0 white;
            color: #c71585;
            text-align: center;
        }

        .cart-items {
            margin-bottom: 30px;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            background: white;
            border-radius: 15px;
            margin-bottom: 15px;
            box-shadow: 0 5px 15px #ff69b4;
        }

        .cart-item-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .cart-item-image {
            width: 60px;
            height: 60px;
            background: #ffc0cb;
            border-radius: 50%;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cart-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .cart-item-name {
            font-size: 1.3rem;
            font-weight: bold;
            color: #c71585;
        }

        .cart-item-price {
            font-size: 1.3rem;
            color: #8b008b;
            font-weight: bold;
        }

        .cart-item-controls {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quantity-btn {
            background: #ff69b4;
            color: white;
            border: none;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            cursor: pointer;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .quantity-btn:hover {
            background: #ff1493;
        }

        .cart-item-quantity {
            font-size: 1.2rem;
            font-weight: bold;
            min-width: 30px;
            text-align: center;
        }

        .remove-btn {
            background: #ff1493;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 10px;
            cursor: pointer;
            margin-left: 10px;
        }

        .remove-btn:hover {
            background: #c71585;
        }

        .cart-total {
            text-align: right;
            font-size: 1.8rem;
            font-weight: bold;
            color: #c71585;
            margin-bottom: 20px;
            text-shadow: 2px 2px 0 white;
        }

        .checkout-btn {
            background: linear-gradient(45deg, #ff1493, #ff69b4);
            color: white;
            border: 5px solid white;
            padding: 15px 30px;
            font-size: 1.4rem;
            font-weight: bold;
            border-radius: 50px;
            cursor: pointer;
            box-shadow: 0 8px 20px #c71585;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 2px;
            width: 100%;
        }

        .checkout-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 12px 25px #c71585;
            background: linear-gradient(45deg, #ff69b4, #ff1493);
        }

        .empty-cart {
            text-align: center;
            font-size: 1.5rem;
            color: #8b008b;
            padding: 30px;
        }

        /* Стили для модального окна авторизации */
        .auth-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 105, 180, 0.95);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .auth-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 30px;
            width: 100%;
            max-width: 860px;
        }

        .side-image {
            width: 200px;
            height: 200px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .auth-content {
            background-color: white;
            padding: 32px;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
            width: 100%;
            max-width: 400px;
            text-align: center;
            flex-shrink: 0;
        }

        .auth-form {
            display: none;
        }

        .auth-form.active {
            display: block;
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .auth-form h2 {
            color: #ff6699;
            margin-bottom: 24px;
            font-size: 24px;
        }

        .auth-form input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ffc0cb;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        .auth-form input:focus {
            outline: none;
            border-color: #ff6699;
            box-shadow: 0 0 5px rgba(255, 102, 153, 0.3);
        }

        .auth-form button {
            width: 100%;
            padding: 14px;
            background-color: #ff6699;
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: bold;
            font-size: 17px;
            cursor: pointer;
            margin-top: 20px;
            transition: background-color 0.3s;
        }

        .auth-form button:hover {
            background-color: #ff3385;
        }

        .toggle-links {
            margin-top: 20px;
        }

        .toggle-links a {
            color: #ff6699;
            text-decoration: none;
            font-size: 16px;
            display: inline-block;
            padding: 8px 0;
            transition: color 0.3s;
        }

        .toggle-links a:hover {
            color: #ff3385;
            text-decoration: underline;
        }

        .auth-message {
            margin-top: 16px;
            font-size: 15px;
            min-height: 20px;
            padding: 10px;
            border-radius: 5px;
        }

        .close-auth {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 2rem;
            color: white;
            cursor: pointer;
            background: none;
            border: none;
        }

        footer {
            text-align: center;
            padding: 30px;
            border-top: 8px dotted #ff69b4;
            margin-top: 40px;
            background: #ffb6c1;
            border-radius: 20px;
            font-size: 1.3rem;
            color: #8b008b;
            font-weight: bold;
        }

        .sparkle {
            position: absolute;
            width: 15px;
            height: 15px;
            background-color: white;
            border-radius: 50%;
            animation: sparkle 2s infinite;
            box-shadow: 0 0 10px white;
        }

        @keyframes sparkle {
            0% { transform: scale(0) rotate(0deg); opacity: 0; }
            50% { transform: scale(1) rotate(180deg); opacity: 1; }
            100% { transform: scale(0) rotate(360deg); opacity: 0; }
        }

        @media (max-width: 768px) {
            .logo h1 {
                font-size: 2rem;
            }

            .hero h2 {
                font-size: 2.5rem;
            }

            .hero p {
                font-size: 1.4rem;
            }

            .header-controls {
                flex-direction: column;
                gap: 10px;
            }

            .auth-container {
                flex-direction: column;
                gap: 20px;
            }

            .side-image {
                width: 160px;
                height: 160px;
            }
        }

                /* Анимации для картинок товаров */
        .product-image {
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            animation: imageLoad 0.8s ease-out;
            animation-fill-mode: both;
        }

        /* Задержки для последовательного появления */
        .product:nth-child(1) .product-image { animation-delay: 0.1s; }
        .product:nth-child(2) .product-image { animation-delay: 0.2s; }
        .product:nth-child(3) .product-image { animation-delay: 0.3s; }
        .product:nth-child(4) .product-image { animation-delay: 0.4s; }
        .product:nth-child(5) .product-image { animation-delay: 0.5s; }
        .product:nth-child(6) .product-image { animation-delay: 0.6s; }
        .product:nth-child(7) .product-image { animation-delay: 0.7s; }
        .product:nth-child(8) .product-image { animation-delay: 0.8s; }

        @keyframes imageLoad {
            from {
                opacity: 0;
                transform: scale(0.8) rotate(-10deg);
                filter: blur(5px);
            }
            to {
                opacity: 1;
                transform: scale(1) rotate(0deg);
                filter: blur(0);
            }
        }

        /* Эффект подъема при наведении */
        .product:hover .product-image {
            transform: translateY(-10px) scale(1.05);
            box-shadow:
                0 20px 40px rgba(255, 105, 180, 0.3),
                0 0 0 6px #ff69b4,
                0 0 0 10px white,
                0 0 0 14px #ff1493;
        }

        /* Блестящий эффект */
        .product-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 50%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 255, 255, 0.4),
                transparent
            );
            transition: left 0.8s;
            z-index: 2;
        }

        .product:hover .product-image::before {
            left: 100%;
        }

        /* Пульсирующая обводка */
        @keyframes pulseBorder {
            0%, 100% {
                box-shadow:
                    0 0 0 3px #ff69b4,
                    0 0 0 6px white,
                    0 0 0 9px #ff1493;
            }
            50% {
                box-shadow:
                    0 0 0 4px #ff1493,
                    0 0 0 8px white,
                    0 0 0 12px #c71585;
            }
        }

        .product:hover .product-image {
            animation: pulseBorder 2s infinite;
        }

        /* Парящие сердечки вокруг картинок */
        .product {
            position: relative;
        }

        .product-hearts {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 3;
        }

        .product-heart {
            position: absolute;
            font-size: 12px;
            opacity: 0;
            animation: floatHeart 3s ease-in-out infinite;
        }

        .product:hover .product-heart {
            opacity: 1;
        }

        .product-heart:nth-child(1) { top: 10%; left: 20%; animation-delay: 0s; }
        .product-heart:nth-child(2) { top: 20%; right: 10%; animation-delay: 0.5s; }
        .product-heart:nth-child(3) { bottom: 30%; left: 10%; animation-delay: 1s; }
        .product-heart:nth-child(4) { bottom: 10%; right: 30%; animation-delay: 1.5s; }

        @keyframes floatHeart {
            0%, 100% {
                transform: translateY(0) rotate(0deg) scale(1);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            50% {
                transform: translateY(-20px) rotate(180deg) scale(1.2);
                opacity: 0.8;
            }
            90% {
                opacity: 0;
            }
        }

        /* Анимация при добавлении в корзину */
        .product-image.add-to-cart-animation {
            animation: addToCartPop 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes addToCartPop {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.2);
            }
            100% {
                transform: scale(1);
            }
        }

        /* Эффект распространения волны */
        .product-image .wave {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 105, 180, 0.3);
            transform: scale(0);
            animation: wave 0.6s ease-out;
            pointer-events: none;
        }

        @keyframes wave {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }

        /* Мерцание для новых товаров */
        .product.new .product-image {
            animation: newProductGlow 2s ease-in-out infinite;
        }

        @keyframes newProductGlow {
            0%, 100% {
                box-shadow:
                    0 0 10px #ff69b4,
                    0 0 20px #ff1493,
                    0 0 30px #c71585;
            }
            50% {
                box-shadow:
                    0 0 15px #ff1493,
                    0 0 30px #c71585,
                    0 0 45px #8b008b;
            }
        }

        /* Бейдж "Новый" */
        .new .product-image::after {
            content: 'NEW';
            position: absolute;
            top: 10px;
            right: 10px;
            background: linear-gradient(45deg, #ff1493, #ff69b4);
            color: white;
            padding: 4px 8px;
            border-radius: 15px;
            font-size: 10px;
            font-weight: bold;
            animation: badgePulse 1.5s ease-in-out infinite;
            z-index: 3;
        }

        @keyframes badgePulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        /* Парящий эффект для всех картинок */
        @keyframes gentleFloat {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-5px);
            }
        }

        .product-image {
            animation: gentleFloat 4s ease-in-out infinite;
        }

        /* Разные скорости парения для разнообразия */
        .product:nth-child(odd) .product-image {
            animation-duration: 5s;
        }

        .product:nth-child(even) .product-image {
            animation-duration: 3s;
        }

        /* Эффект сепии при загрузке */
        .product-image.loading img {
            filter: sepia(1) brightness(0.8);
        }

        /* Постепенное проявление цвета */
        @keyframes colorize {
            from {
                filter: sepia(1) brightness(0.8);
            }
            to {
                filter: sepia(0) brightness(1);
            }
        }

        .product-image img.loaded {
            animation: colorize 1s ease;
        }

                /* 3D Эффекты для картинок товаров */
        .product-image {
            transform-style: preserve-3d;
            perspective: 1000px;
            transition: all 0.6s cubic-bezier(0.23, 1, 0.32, 1);
            position: relative;
        }

        /* 3D Наклон при наведении */
        .product:hover .product-image {
            transform:
                translateY(-15px)
                rotateX(8deg)
                rotateY(5deg)
                scale(1.08);
            box-shadow:
                0 25px 50px rgba(255, 105, 180, 0.4),
                0 0 0 3px #ff69b4,
                0 0 0 6px white,
                0 0 0 9px #ff1493;
        }

        /* 3D Тень под картинкой */
        .product-image::after {
            content: '';
            position: absolute;
            bottom: -25px;
            left: 10%;
            width: 80%;
            height: 30px;
            background: radial-gradient(ellipse at center,
                rgba(255, 105, 180, 0.6) 0%,
                rgba(255, 20, 147, 0.3) 30%,
                transparent 70%);
            border-radius: 50%;
            transform: rotateX(75deg) translateZ(-20px);
            opacity: 0;
            transition: all 0.5s ease;
            filter: blur(10px);
            z-index: -1;
        }

        .product:hover .product-image::after {
            opacity: 0.8;
            bottom: -20px;
        }

        /* 3D Рамка вокруг картинки */
        .product-image::before {
            content: '';
            position: absolute;
            top: -5px;
            left: -5px;
            right: -5px;
            bottom: -5px;
            background: linear-gradient(45deg,
                #ff69b4, #ff1493, #c71585, #ff69b4);
            border-radius: 50%;
            z-index: -1;
            opacity: 0;
            transform: translateZ(-10px);
            transition: all 0.5s ease;
            animation: rotate3d 3s linear infinite;
        }

        .product:hover .product-image::before {
            opacity: 0.8;
            top: -8px;
            left: -8px;
            right: -8px;
            bottom: -8px;
        }

        @keyframes rotate3d {
            0% {
                transform: translateZ(-10px) rotate(0deg);
            }
            100% {
                transform: translateZ(-10px) rotate(360deg);
            }
        }

        /* 3D Эффект парения */
        @keyframes float3d {
            0%, 100% {
                transform:
                    translateY(0px)
                    rotateX(0deg)
                    rotateY(0deg)
                    translateZ(0px);
            }
            25% {
                transform:
                    translateY(-5px)
                    rotateX(2deg)
                    rotateY(1deg)
                    translateZ(5px);
            }
            50% {
                transform:
                    translateY(-8px)
                    rotateX(-1deg)
                    rotateY(-1deg)
                    translateZ(8px);
            }
            75% {
                transform:
                    translateY(-5px)
                    rotateX(-2deg)
                    rotateY(2deg)
                    translateZ(5px);
            }
        }

        .product-image {
            animation: float3d 6s ease-in-out infinite;
        }

        /* Разная скорость парения для разнообразия */
        .product:nth-child(3n+1) .product-image {
            animation-duration: 7s;
            animation-delay: 0s;
        }

        .product:nth-child(3n+2) .product-image {
            animation-duration: 5s;
            animation-delay: 0.5s;
        }

        .product:nth-child(3n+3) .product-image {
            animation-duration: 6s;
            animation-delay: 1s;
        }

        /* 3D Эффект переворота */
        .product-image.flip {
            animation: flip3d 1.2s ease-in-out;
        }

        @keyframes flip3d {
            0% {
                transform: rotateY(0deg) scale(1);
            }
            50% {
                transform: rotateY(180deg) scale(1.1);
            }
            100% {
                transform: rotateY(360deg) scale(1);
            }
        }

        /* 3D Эффект встряски */
        .product-image.shake {
            animation: shake3d 0.8s ease-in-out;
        }

        @keyframes shake3d {
            0%, 100% {
                transform: translateX(0) translateY(0) rotate(0deg);
            }
            25% {
                transform: translateX(-3px) translateY(-3px) rotate(-1deg);
            }
            50% {
                transform: translateX(3px) translateY(3px) rotate(1deg);
            }
            75% {
                transform: translateX(-2px) translateY(-2px) rotate(-0.5deg);
            }
        }

        /* 3D Эффект пульсации */
        .product-image.pulse3d {
            animation: pulse3d 2s ease-in-out infinite;
        }

        @keyframes pulse3d {
            0%, 100% {
                transform:
                    scale(1)
                    rotateX(0deg)
                    rotateY(0deg)
                    translateZ(0px);
                box-shadow:
                    0 0 0 0 rgba(255, 105, 180, 0.4);
            }
            50% {
                transform:
                    scale(1.05)
                    rotateX(2deg)
                    rotateY(2deg)
                    translateZ(5px);
                box-shadow:
                    0 0 0 10px rgba(255, 105, 180, 0);
            }
        }

        /* 3D Эффект волны */
        .product-image.wave3d {
            animation: wave3d 2s ease-out;
        }

        @keyframes wave3d {
            0% {
                transform:
                    scale(1)
                    rotateX(0deg)
                    rotateY(0deg);
                box-shadow:
                    0 0 0 0 rgba(255, 105, 180, 0.6),
                    0 0 0 0 rgba(255, 20, 147, 0.4),
                    0 0 0 0 rgba(199, 21, 133, 0.2);
            }
            50% {
                transform:
                    scale(1.1)
                    rotateX(5deg)
                    rotateY(5deg);
            }
            100% {
                transform:
                    scale(1)
                    rotateX(0deg)
                    rotateY(0deg);
                box-shadow:
                    0 0 0 20px rgba(255, 105, 180, 0),
                    0 0 0 40px rgba(255, 20, 147, 0),
                    0 0 0 60px rgba(199, 21, 133, 0);
            }
        }

        /* 3D Эффект отражения */
        .product-image-container {
            position: relative;
            display: inline-block;
        }

        .product-image-reflection {
            position: absolute;
            top: 100%;
            left: 5%;
            width: 90%;
            height: 20px;
            background: linear-gradient(to bottom,
                rgba(255, 105, 180, 0.3) 0%,
                transparent 100%);
            border-radius: 50%;
            transform: rotateX(75deg) scaleY(0.3);
            opacity: 0;
            transition: all 0.5s ease;
            filter: blur(5px);
        }

        .product:hover .product-image-reflection {
            opacity: 0.6;
            height: 30px;
        }

        /* 3D Эффект неонового свечения */
        .product-image.neon-glow {
            animation: neonPulse3d 2s ease-in-out infinite alternate;
        }

        @keyframes neonPulse3d {
            from {
                box-shadow:
                    0 0 5px #ff69b4,
                    0 0 10px #ff1493,
                    0 0 15px #c71585,
                    0 0 20px #8b008b,
                    inset 0 0 10px rgba(255, 105, 180, 0.1);
                transform: translateZ(5px);
            }
            to {
                box-shadow:
                    0 0 10px #ff69b4,
                    0 0 20px #ff1493,
                    0 0 30px #c71585,
                    0 0 40px #8b008b,
                    inset 0 0 20px rgba(255, 105, 180, 0.2);
                transform: translateZ(15px);
            }
        }

        /* 3D Частицы */
        .particle3d {
            animation: particleFloat3d 1.5s ease-out forwards;
        }

        @keyframes particleFloat3d {
            0% {
                opacity: 1;
                transform:
                    translate(0, 0)
                    rotate(0deg)
                    scale(1)
                    translateZ(0px);
            }
            100% {
                opacity: 0;
                transform:
                    translate(
                        ${() => (Math.random() - 0.5) * 200}px,
                        ${() => (Math.random() - 0.5) * 200}px
                    )
                    rotate(${() => Math.random() * 360}deg)
                    scale(0)
                    translateZ(50px);
            }
        }

        /* Интерактивный 3D эффект */
        .product-image.interactive-3d {
            cursor: pointer;
            transition: transform 0.1s linear;
        }

        /* Адаптивность для 3D эффектов */
        @media (max-width: 768px) {
            .product:hover .product-image {
                transform:
                    translateY(-8px)
                    rotateX(5deg)
                    scale(1.05);
            }

            .product-image::after {
                display: none;
            }
        }

        /* Стили для кликабельного логотипа */
        .logo {
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo:hover {
            transform: scale(1.05) rotate(-1deg);
        }

        .logo:active {
            transform: scale(0.95) rotate(1deg);
            transition: all 0.1s ease;
        }

        /* Анимация пульсации при наведении на логотип */
        .logo:hover .logo-icon {
            animation: logoPulse 1.5s ease-in-out infinite;
        }

        @keyframes logoPulse {
            0%, 100% {
                transform: scale(1);
                box-shadow:
                    0 0 0 0 rgba(255, 105, 180, 0.4),
                    0 0 0 0 rgba(255, 20, 147, 0.3);
            }
            50% {
                transform: scale(1.08);
                box-shadow:
                    0 0 0 10px rgba(255, 105, 180, 0),
                    0 0 0 20px rgba(255, 20, 147, 0);
            }
        }

        /* Свечение текста при наведении */
        .logo:hover h1 {
            animation: textGlow 2s ease-in-out infinite;
        }

        @keyframes textGlow {
            0%, 100% {
                text-shadow:
                    3px 3px 0 #ffb6c1,
                    6px 6px 0 rgba(255, 105, 180, 0.3);
            }
            50% {
                text-shadow:
                    3px 3px 0 #ffb6c1,
                    6px 6px 15px rgba(255, 105, 180, 0.6);
            }
        }

        /* Эффект "волны" при клике */
        .logo.clicked::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(255, 105, 180, 0.3) 0%, transparent 70%);
            border-radius: 50%;
            transform: translate(-50%, -50%) scale(0);
            animation: clickWave 0.6s ease-out;
            z-index: -1;
        }

        @keyframes clickWave {
            to {
                transform: translate(-50%, -50%) scale(2);
                opacity: 0;
            }
        }

        /* Подсветка логотипа при загрузке страницы */
        .logo-icon {
            animation: gentleFloat 4s ease-in-out infinite;
        }

        @keyframes gentleFloat {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            25% {
                transform: translateY(-3px) rotate(1deg);
            }
            75% {
                transform: translateY(2px) rotate(-1deg);
            }
        }

        /* Адаптивность для мобильных */
        @media (max-width: 768px) {
            .logo::after {
                font-size: 12px;
                bottom: -5px;
                right: -5px;
            }

            .logo:hover {
                transform: scale(1.03);
            }
        }

        /* Анимации для частиц логотипа */
        .logo-particle {
            animation: logoParticleFloat 1.2s ease-out forwards;
        }

        @keyframes logoParticleFloat {
            0% {
                opacity: 1;
                transform:
                    translate(0, 0)
                    rotate(0deg)
                    scale(1);
            }
            100% {
                opacity: 0;
                transform:
                    translate(
                        ${() => (Math.random() - 0.5) * 150}px,
                        ${() => (Math.random() - 0.5) * 150}px
                    )
                    rotate(${() => Math.random() * 360}deg)
                    scale(0);
            }
        }

        /* Анимации для сообщения о переходе */
        @keyframes messageAppear {
            from {
                opacity: 0;
                transform: translate(-50%, -50%) scale(0.5);
            }
            to {
                opacity: 1;
                transform: translate(-50%, -50%) scale(1);
            }
        }

        @keyframes messageDisappear {
            from {
                opacity: 1;
                transform: translate(-50%, -50%) scale(1);
            }
            to {
                opacity: 0;
                transform: translate(-50%, -50%) scale(0.5);
            }
        }

        /* Предотвращение выделения текста при кликах */
        .logo {
            user-select: none;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
        }

        .logo h1 {
            user-select: none;
            pointer-events: none;
        }
        /* Анимации для уведомления о сбросе категории */
        @keyframes notificationSlideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes notificationSlideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }

        .notification-content {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .notification-icon {
            font-size: 1.3rem;
            animation: bounce 1s ease infinite;
        }

        .notification-text {
            font-size: 1rem;
        }

        /* Анимации для уведомлений */
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideOutRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }

    </style>
</head>
<body>
    <div class="container">
        <header>
<div class="logo">
    <div class="logo-icon">
        <img src="images/logo.gif" alt="Hello Kitty Store"
             onerror="this.style.display='none'">
    </div>
    <h1>Hello Kitty Store</h1>
</div>
            <div class="header-controls">
                <button class="cart-btn" id="cartBtn">
                    Корзина <span class="cart-count">0</span>
                </button>
                <div id="userSection">
                    <?php if ($user): ?>
                        <div class="user-info">
                            <span>Привет, <?php echo htmlspecialchars($user['username']); ?>!</span>
                            <a href="dashboard.php" class="auth-btn" style="text-decoration: none; display: inline-block;">Профиль</a>
                            <a href="logout.php" class="logout-btn">Выйти</a>
                        </div>
                    <?php else: ?>
                        <button class="auth-btn" id="authBtn">Войти</button>
                    <?php endif; ?>
                </div>
            </div>
        </header>

        <section class="hero">
            <h2>Добро пожаловать в магазин Hello Kitty!</h2>
            <p>Самые милые и розовые товары с Hello Kitty только у нас!</p>
            <?php if ($user): ?>
                <p style="font-size: 1.4rem; color: #c71585;">Рады видеть вас снова, <?php echo htmlspecialchars($user['username']); ?>! 🎀</p>
            <?php else: ?>
                <p style="font-size: 1.4rem; color: #c71585;">Зарегистрируйтесь, чтобы получить скидку 10% на первую покупку! 🎁</p>
            <?php endif; ?>
        </section>

        <div class="categories">
            <button class="category-btn active" data-category="all">Все товары</button>
            <button class="category-btn" data-category="toys">Игрушки</button>
            <button class="category-btn" data-category="clothes">Одежда</button>
            <button class="category-btn" data-category="accessories">Аксессуары</button>
            <button class="category-btn" data-category="stationery">Канцелярия</button>
        </div>

        <section class="products" id="productsContainer">
            <!-- Товары будут загружены через JavaScript -->
        </section>

        <section class="cart-section" id="cartSection">
            <h2>Корзина</h2>
            <div class="cart-items" id="cartItems">
                <div class="empty-cart">Корзина пуста</div>
            </div>
            <div class="cart-total" id="cartTotal">Итого: 0 ₽</div>
            <button class="checkout-btn" id="checkoutBtn">Оформить заказ</button>
        </section>
    </div>

    <footer>
        <p>© 2025 Hello Kitty Store. Все права защищены.</p>
    </footer>

    <!-- Модальное окно авторизации -->
    <div class="auth-modal" id="authModal">
        <button class="close-auth" id="closeAuth">&times;</button>
        <div class="auth-container">
            <img src="images/1.png" alt="Левая картинка" class="side-image left">
            <div class="auth-content">
                <form id="loginForm" class="auth-form active">
                    <h2>Вход</h2>
                    <input type="text" id="loginEmailOrUsername" placeholder="Email или логин" maxlength="200" required>
                    <input type="password" id="loginPassword" placeholder="Пароль" maxlength="200" required>
                    <button type="submit">Войти</button>
                    <div class="toggle-links">
                        <a href="#" id="showRegisterLink">Регистрация</a>
                    </div>
                    <p id="loginMessage" class="auth-message"></p>
                </form>

                <form id="registerForm" class="auth-form">
                    <h2>Регистрация</h2>
                    <input type="email" id="regEmail" placeholder="Email" maxlength="200" required>
                    <input type="text" id="regUsername" placeholder="Логин" maxlength="200" required>
                    <input type="password" id="regPassword" placeholder="Пароль" maxlength="200" required>
                    <input type="password" id="regConfirmPassword" placeholder="Повторите пароль" maxlength="200" required>
                    <button type="submit">Зарегистрироваться</button>
                    <div class="toggle-links">
                        <a href="#" id="showLoginLink">Авторизация</a>
                    </div>
                    <p id="registerMessage" class="auth-message"></p>
                </form>
            </div>
            <img src="images/2.png" alt="Правая картинка" class="side-image right">
        </div>
    </div>

    <script>
        // Данные товаров с картинками
        const products = [
            {
                id: 1,
                name: "Плюшевая Hello Kitty",
                description: "Мягкая игрушка 25 см",
                price: 1499,
                category: "toys",
                image: "images/products/igry.jpg"
            },
            {
                id: 2,
                name: "Футболка Hello Kitty",
                description: "Хлопковая футболка с принтом",
                price: 1299,
                category: "clothes",
                image: "images/products/fut.jpg"
            },
            {
                id: 3,
                name: "Рюкзак Hello Kitty",
                description: "Школьный рюкзак с брелком",
                price: 2199,
                category: "accessories",
                image: "images/products/ruk.jpg"
            },
            {
                id: 4,
                name: "Термос Hello Kitty",
                description: "Термос 500 мл",
                price: 1799,
                category: "accessories",
                image: "images/products/ter.jpg"
            },
            {
                id: 5,
                name: "Подвеска Hello Kitty",
                description: "Серебряная подвеска",
                price: 4599,
                category: "accessories",
                image: "images/products/pod.jpg"
            },
            {
                id: 6,
                name: "Блокнот ",
                description: "Блокнот на 100 листов",
                price: 899,
                category: "stationery",
                image: "images/products/blok.jpg"
            },
            {
                id: 7,
                name: "Кружка Hello Kitty",
                description: "Керамическая кружка 350 мл",
                price: 799,
                category: "accessories",
                image: "images/products/kryg.jpg"
            },
            {
                id: 8,
                name: "Чехол на телефон",
                description: "Чехол для Iphone",
                price: 1499,
                category: "accessories",
                image: "images/products/chex.jpg"
            },
            {
                id: 9,
                name: "Толстовка Hello Kitty",
                description: "Теплая толстовка с капюшоном",
                price: 2499,
                category: "clothes",
                image: "images/products/tol.jpg"
            },
            {
                id: 10,
                name: "Косметичка Hello Kitty",
                description: "Маленькая, но очень удобная",
                price: 899,
                category: "accessories",
                image: "images/products/kosm.jpg"
            },
            {
                id: 11,
                name: "Сумка Hello Kitty",
                description: "Сумка через плечо",
                price: 999,
                category: "accessories",
                image: "images/products/sum.jpg"
            },
            {
                id: 12,
                name: "Наклейки Hello Kitty",
                description: "Набор из 50 наклеек",
                price: 299,
                category: "stationery",
                image: "images/products/nakl.jpg"
            }
        ];

        // Корзина
        let cart = [];

        // Элементы DOM
        const cartBtn = document.getElementById('cartBtn');
        const cartSection = document.getElementById('cartSection');
        const cartItems = document.getElementById('cartItems');
        const cartTotal = document.getElementById('cartTotal');
        const cartCount = document.querySelector('.cart-count');
        const checkoutBtn = document.getElementById('checkoutBtn');
        const productsContainer = document.getElementById('productsContainer');
        const categoryButtons = document.querySelectorAll('.category-btn');
        const authBtn = document.getElementById('authBtn');
        const authModal = document.getElementById('authModal');
        const closeAuth = document.getElementById('closeAuth');
        const userSection = document.getElementById('userSection');

        // Элементы авторизации
        const loginForm = document.getElementById('loginForm');
        const registerForm = document.getElementById('registerForm');
        const showRegisterLink = document.getElementById('showRegisterLink');
        const showLoginLink = document.getElementById('showLoginLink');
        const loginMessage = document.getElementById('loginMessage');
        const registerMessage = document.getElementById('registerMessage');

        function init() {
            createSparkles();
            renderProducts('all');
            setupEventListeners();
            loadCartFromStorage();
            updateCartDisplay();

            // Добавленные функции для анимаций
            initProductAnimations();
            markNewProducts();
            initImageLoading();

            // 3D эффекты
            init3DEffects();
            activateInteractive3D();
            startRandom3DAnimations();

            // Добавьте эту строку для кликабельного логотипа:
            initLogoClick();
        }

        // Добавление искрящихся элементов
        function createSparkles() {
            const body = document.querySelector('body');
            for (let i = 0; i < 25; i++) {
                const sparkle = document.createElement('div');
                sparkle.classList.add('sparkle');
                sparkle.style.left = Math.random() * 100 + 'vw';
                sparkle.style.top = Math.random() * 100 + 'vh';
                sparkle.style.animationDelay = Math.random() * 2 + 's';
                body.appendChild(sparkle);
            }
        }

        // Настройка обработчиков событий
        function setupEventListeners() {
            // Открытие/закрытие корзины
            cartBtn.addEventListener('click', function() {
                if (cartSection.style.display === 'block') {
                    cartSection.style.display = 'none';
                } else {
                    cartSection.style.display = 'block';
                }
            });

            // Кнопки категорий
            categoryButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const category = this.getAttribute('data-category');

                    // Убираем активный класс у всех кнопок
                    categoryButtons.forEach(btn => btn.classList.remove('active'));

                    // Добавляем активный класс текущей кнопке
                    this.classList.add('active');

                    // Отображаем товары выбранной категории
                    renderProducts(category);
                });
            });

            // Оформление заказа
            checkoutBtn.addEventListener('click', function() {
                if (cart.length === 0) {
                    alert('Корзина пуста!');
                    return;
                }

                const total = calculateCartTotal();
                const orderNumber = 'ORD-' + Date.now().toString().slice(-6);

                alert(`Заказ оформлен!\nНомер заказа: ${orderNumber}\nСумма заказа: ${total} ₽\n\nСпасибо за покупку!`);

                // Очищаем корзину
                cart = [];
                saveCartToStorage();
                updateCartDisplay();

                // Закрываем корзину
                cartSection.style.display = 'none';
            });

            // Авторизация (только если пользователь не авторизован)
            <?php if (!$user): ?>
            if (authBtn) {
                authBtn.addEventListener('click', function() {
                    authModal.style.display = 'flex';
                });
            }

            closeAuth.addEventListener('click', function() {
                authModal.style.display = 'none';
            });

            window.addEventListener('click', function(event) {
                if (event.target === authModal) {
                    authModal.style.display = 'none';
                }
            });

            // Переключение форм авторизации
            showRegisterLink.addEventListener('click', (e) => {
                e.preventDefault();
                loginForm.classList.remove('active');
                registerForm.classList.add('active');
                clearAuthMessages();
            });

            showLoginLink.addEventListener('click', (e) => {
                e.preventDefault();
                registerForm.classList.remove('active');
                loginForm.classList.add('active');
                clearAuthMessages();
            });

            // Регистрация
            registerForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                registerMessage.textContent = 'Загрузка...';
                registerMessage.style.color = '#ff6699';

                const data = {
                    email: document.getElementById('regEmail').value.trim(),
                    username: document.getElementById('regUsername').value.trim(),
                    password: document.getElementById('regPassword').value,
                    confirm: document.getElementById('regConfirmPassword').value
                };

                try {
                    const res = await fetch('register.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(data)
                    });

                    const json = await res.json();
                    registerMessage.style.color = json.success ? 'green' : '#d32f2f';
                    registerMessage.textContent = json.message;

                    if (json.success) {
                        // Переключаем на форму входа
                        setTimeout(() => {
                            registerForm.classList.remove('active');
                            loginForm.classList.add('active');
                            // Очищаем форму регистрации
                            document.getElementById('regEmail').value = '';
                            document.getElementById('regUsername').value = '';
                            document.getElementById('regPassword').value = '';
                            document.getElementById('regConfirmPassword').value = '';
                        }, 800);
                    }
                } catch (err) {
                    registerMessage.style.color = '#d32f2f';
                    registerMessage.textContent = 'Ошибка соединения с сервером';
                }
            });

            // Вход
            loginForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                loginMessage.textContent = 'Загрузка...';
                loginMessage.style.color = '#ff6699';

                const data = {
                    login: document.getElementById('loginEmailOrUsername').value.trim(),
                    password: document.getElementById('loginPassword').value
                };

                try {
                    const res = await fetch('login.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(data)
                    });

                    const json = await res.json();
                    loginMessage.style.color = json.success ? 'green' : '#d32f2f';
                    loginMessage.textContent = json.message;

                    if (json.success) {
                        // Обновляем страницу после успешного входа
                        setTimeout(() => {
                            window.location.reload();
                        }, 800);
                    }
                } catch (err) {
                    loginMessage.style.color = '#d32f2f';
                    loginMessage.textContent = 'Ошибка соединения с сервером';
                }
            });
            <?php endif; ?>
        }

        // Очистка сообщений авторизации
        function clearAuthMessages() {
            loginMessage.textContent = '';
            registerMessage.textContent = '';
        }

        // Отображение товаров по категориям
        function renderProducts(category) {
            productsContainer.innerHTML = '';

            const filteredProducts = category === 'all'
                ? products
                : products.filter(product => product.category === category);

            filteredProducts.forEach(product => {
                const productElement = document.createElement('div');
                productElement.classList.add('product');

                // Создаем HTML для картинки товара
                const imageHTML = product.image
                    ? `<div class="product-image-container">
                          <div class="product-image">
                              <img src="${product.image}" alt="${product.name}"
                                   onerror="this.style.display='none'">
                          </div>
                          <div class="product-image-reflection"></div>
                       </div>`
                    : `<div class="product-image-container">
                          <div class="product-image"></div>
                          <div class="product-image-reflection"></div>
                       </div>`;

                productElement.innerHTML = `
                    ${imageHTML}
                    <h3>${product.name}</h3>
                    <p>${product.description}</p>
                    <div class="product-price">${product.price} ₽</div>
                    <button class="add-to-cart" data-id="${product.id}">В корзину</button>
                `;
                productsContainer.appendChild(productElement);
            });

            // Добавляем обработчики для кнопок "В корзину"
            document.querySelectorAll('.add-to-cart').forEach(button => {
                button.addEventListener('click', function() {
                    const productId = parseInt(this.getAttribute('data-id'));
                    addToCart(productId);
                });
            });
        }

        // Добавление товара в корзину
        function addToCart(productId) {
            const product = products.find(p => p.id === productId);

            if (!product) return;

            // Проверяем, есть ли товар уже в корзине
            const existingItem = cart.find(item => item.id === productId);

            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({
                    id: product.id,
                    name: product.name,
                    price: product.price,
                    quantity: 1
                });
            }

            saveCartToStorage();
            updateCartDisplay();

            // Показываем корзину
            cartSection.style.display = 'block';

            // Анимация добавления
            const cartBtn = document.querySelector('.cart-btn');
            cartBtn.style.transform = 'scale(1.2)';
            setTimeout(() => {
                cartBtn.style.transform = 'scale(1)';
            }, 300);
        }

        // Обновление количества товара в корзине
        function updateCartItemQuantity(productId, change) {
            const item = cart.find(item => item.id === productId);

            if (item) {
                item.quantity += change;

                if (item.quantity <= 0) {
                    // Удаляем товар, если количество стало 0 или меньше
                    cart = cart.filter(item => item.id !== productId);
                }

                saveCartToStorage();
                updateCartDisplay();
            }
        }

        // Удаление товара из корзины
        function removeFromCart(productId) {
            cart = cart.filter(item => item.id !== productId);
            saveCartToStorage();
            updateCartDisplay();
        }

        // Расчет общей суммы корзины
        function calculateCartTotal() {
            return cart.reduce((total, item) => total + (item.price * item.quantity), 0);
        }

        // Обновление отображения корзины
        function updateCartDisplay() {
            // Очищаем корзину
            cartItems.innerHTML = '';

            if (cart.length === 0) {
                cartItems.innerHTML = '<div class="empty-cart">Корзина пуста</div>';
                cartTotal.textContent = 'Итого: 0 ₽';
                cartCount.textContent = '0';
                return;
            }

            // Добавляем товары
            cart.forEach(item => {
                const product = products.find(p => p.id === item.id);
                const cartItem = document.createElement('div');
                cartItem.classList.add('cart-item');

                // Создаем HTML для картинки в корзине
                const imageHTML = product && product.image
                    ? `<img src="${product.image}" alt="${item.name}"
                           onerror="this.style.display='none'">`
                    : '';

                cartItem.innerHTML = `
                    <div class="cart-item-info">
                        <div class="cart-item-image">
                            ${imageHTML}
                        </div>
                        <div class="cart-item-name">${item.name}</div>
                    </div>
                    <div class="cart-item-controls">
                        <button class="quantity-btn minus" data-id="${item.id}">-</button>
                        <span class="cart-item-quantity">${item.quantity}</span>
                        <button class="quantity-btn plus" data-id="${item.id}">+</button>
                        <button class="remove-btn" data-id="${item.id}">Удалить</button>
                    </div>
                    <div class="cart-item-price">${item.price * item.quantity} ₽</div>
                `;
                cartItems.appendChild(cartItem);
            });

            // Добавляем обработчики для кнопок в корзине
            document.querySelectorAll('.quantity-btn.minus').forEach(button => {
                button.addEventListener('click', function() {
                    const productId = parseInt(this.getAttribute('data-id'));
                    updateCartItemQuantity(productId, -1);
                });
            });

            document.querySelectorAll('.quantity-btn.plus').forEach(button => {
                button.addEventListener('click', function() {
                    const productId = parseInt(this.getAttribute('data-id'));
                    updateCartItemQuantity(productId, 1);
                });
            });

            document.querySelectorAll('.remove-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const productId = parseInt(this.getAttribute('data-id'));
                    removeFromCart(productId);
                });
            });

            // Обновляем итоговую сумму
            const total = calculateCartTotal();
            cartTotal.textContent = `Итого: ${total} ₽`;

            // Обновляем счетчик корзины
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            cartCount.textContent = totalItems;
        }

        // Сохранение корзины в localStorage
        function saveCartToStorage() {
            localStorage.setItem('helloKittyCart', JSON.stringify(cart));
        }

        // Загрузка корзины из localStorage
        function loadCartFromStorage() {
            const savedCart = localStorage.getItem('helloKittyCart');
            if (savedCart) {
                cart = JSON.parse(savedCart);
            }

                    // Анимация при наведении на товары
        function initProductAnimations() {
            const products = document.querySelectorAll('.product');

            products.forEach(product => {
                // Создаем сердечки вокруг товара
                createProductHearts(product);

                // Анимация при клике "В корзину"
                const addToCartBtn = product.querySelector('.add-to-cart');
                if (addToCartBtn) {
                    addToCartBtn.addEventListener('click', function() {
                        animateProductClick(product);
                    });
                }
            });
        }

        // Создание парящих сердечек
        function createProductHearts(product) {
            const heartsContainer = document.createElement('div');
            heartsContainer.className = 'product-hearts';

            for (let i = 0; i < 4; i++) {
                const heart = document.createElement('div');
                heart.className = 'product-heart';
                heart.textContent = '💖';
                heartsContainer.appendChild(heart);
            }

            product.appendChild(heartsContainer);
        }

        // Анимация при клике на товар
        function animateProductClick(product) {
            const productImage = product.querySelector('.product-image');

            // Анимация увеличения
            productImage.classList.add('add-to-cart-animation');
            setTimeout(() => {
                productImage.classList.remove('add-to-cart-animation');
            }, 600);

            // Эффект волны
            createWaveEffect(productImage);
        }

        // Создание волнового эффекта
        function createWaveEffect(element) {
            const wave = document.createElement('div');
            wave.className = 'wave';

            const rect = element.getBoundingClientRect();
            wave.style.cssText = `
                position: absolute;
                top: 50%;
                left: 50%;
                width: ${rect.width}px;
                height: ${rect.height}px;
                margin-left: -${rect.width/2}px;
                margin-top: -${rect.height/2}px;
                z-index: 1;
            `;

            element.appendChild(wave);

            setTimeout(() => {
                wave.remove();
            }, 600);
        }

        // Отметить новые товары
        function markNewProducts() {
            const products = document.querySelectorAll('.product');
            // Помечаем первые 3 товара как новые
            products.forEach((product, index) => {
                if (index < 3) {
                    product.classList.add('new');
                }
            });
        }

        // Анимация загрузки изображений
        function initImageLoading() {
            const images = document.querySelectorAll('.product-image img');

            images.forEach(img => {
                const productImage = img.closest('.product-image');
                productImage.classList.add('loading');

                img.addEventListener('load', function() {
                    productImage.classList.remove('loading');
                    productImage.classList.add('loaded');
                });

                // На случай ошибки загрузки
                img.addEventListener('error', function() {
                    productImage.classList.remove('loading');
                    productImage.innerHTML = '🎀';
                });
            });
        }

        }

        // Запуск приложения

                // 3D Эффекты для картинок
        function init3DEffects() {
            const productImages = document.querySelectorAll('.product-image');

            productImages.forEach(image => {
                // Эффект параллакса при движении мыши
                image.addEventListener('mousemove', function(e) {
                    if (!this.classList.contains('interactive-3d')) return;

                    const rect = this.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;

                    const centerX = rect.width / 2;
                    const centerY = rect.height / 2;

                    const rotateY = ((x - centerX) / centerX) * 10;
                    const rotateX = ((centerY - y) / centerY) * 10;

                    this.style.transform = `
                        translateY(-10px)
                        rotateX(${rotateX}deg)
                        rotateY(${rotateY}deg)
                        scale(1.05)
                    `;
                });

                // Сброс позиции при уходе мыши
                image.addEventListener('mouseleave', function() {
                    if (!this.classList.contains('interactive-3d')) return;

                    this.style.transform = `
                        translateY(-15px)
                        rotateX(8deg)
                        rotateY(5deg)
                        scale(1.08)
                    `;
                });

                // Клик для специальных эффектов
                image.addEventListener('click', function() {
                    create3DClickEffect(this);
                });
            });
        }

        // Создание 3D эффекта при клике
        function create3DClickEffect(element) {
            // Эффект волны
            element.classList.add('wave3d');
            setTimeout(() => {
                element.classList.remove('wave3d');
            }, 2000);

            // Создание 3D частиц
            create3DParticles(element);
        }

        // Создание 3D частиц
        function create3DParticles(element) {
            const rect = element.getBoundingClientRect();
            const particles = ['💖', '✨', '🎀', '⭐', '🌟'];

            for (let i = 0; i < 8; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle3d';
                particle.textContent = particles[Math.floor(Math.random() * particles.length)];
                particle.style.cssText = `
                    position: fixed;
                    left: ${rect.left + rect.width/2}px;
                    top: ${rect.top + rect.height/2}px;
                    font-size: ${Math.random() * 10 + 15}px;
                    z-index: 1000;
                    pointer-events: none;
                    animation: particleFloat3d 1.5s ease-out forwards;
                `;

                document.body.appendChild(particle);

                // Удаление частицы после анимации
                setTimeout(() => {
                    particle.remove();
                }, 1500);
            }
        }

        // Активация интерактивного 3D для некоторых товаров
        function activateInteractive3D() {
            const products = document.querySelectorAll('.product');
            products.forEach((product, index) => {
                if (index % 2 === 0) { // Каждый второй товар
                    const image = product.querySelector('.product-image');
                    image.classList.add('interactive-3d');
                }
            });
        }

        // Случайные 3D анимации
        function startRandom3DAnimations() {
            setInterval(() => {
                const products = document.querySelectorAll('.product:not(:hover)');
                if (products.length > 0) {
                    const randomProduct = products[Math.floor(Math.random() * products.length)];
                    const image = randomProduct.querySelector('.product-image');

                    if (image && Math.random() > 0.7) {
                        // Случайная анимация
                        const animations = ['pulse3d', 'shake'];
                        const randomAnim = animations[Math.floor(Math.random() * animations.length)];

                        image.classList.add(randomAnim);
                        setTimeout(() => {
                            image.classList.remove(randomAnim);
                        }, 2000);
                    }
                }
            }, 3000);
        }

        // Обработчик клика на логотип - РАБОЧАЯ ВЕРСИЯ
        function initLogoClick() {
            const logo = document.querySelector('.logo');

            if (!logo) {
                console.log('Логотип не найден');
                return;
            }

            console.log('Инициализация клика на логотип...');

            // Делаем логотип кликабельным
            logo.style.cursor = 'pointer';
            logo.title = 'Показать все товары';

            // Убираем все старые обработчики
            logo.replaceWith(logo.cloneNode(true));
            const newLogo = document.querySelector('.logo');

            // Добавляем новый обработчик
            newLogo.addEventListener('click', function(e) {
                console.log('🎯 Клик по логотипу!');
                e.preventDefault();
                e.stopPropagation();

                // Анимация
                this.style.transform = 'scale(0.95)';
                this.style.transition = 'transform 0.2s ease';

                // Сбрасываем категорию
                resetToAllProducts();

                // Возвращаем размер
                setTimeout(() => {
                    this.style.transform = 'scale(1)';
                }, 200);
            });
        }

        // Функция сброса категорий
        function resetToAllProducts() {
            console.log('🔄 Сброс к "Все товары"...');

            // Находим кнопку "Все товары"
            const allButton = document.querySelector('.category-btn[data-category="all"]');

            if (!allButton) {
                console.error('❌ Кнопка "Все товары" не найдена!');
                // Пробуем найти по тексту
                const buttons = document.querySelectorAll('.category-btn');
                buttons.forEach(btn => {
                    if (btn.textContent.includes('Все товары')) {
                        console.log('✅ Найдена кнопка по тексту');
                        simulateButtonClick(btn);
                        return;
                    }
                });
                return;
            }

            console.log('✅ Кнопка "Все товары" найдена:', allButton);
            simulateButtonClick(allButton);
        }

        // Функция имитации клика на кнопке
        function simulateButtonClick(button) {
            console.log('🖱️ Имитируем клик на кнопке:', button.textContent);

            // 1. Убираем active у всех кнопок
            const allButtons = document.querySelectorAll('.category-btn');
            allButtons.forEach(btn => {
                btn.classList.remove('active');
            });

            // 2. Добавляем active целевой кнопке
            button.classList.add('active');

            // 3. Получаем категорию
            const category = button.getAttribute('data-category');
            console.log('📁 Категория для отображения:', category);

            // 4. Вызываем renderProducts
            if (typeof renderProducts === 'function') {
                console.log('🎨 Вызываем renderProducts...');
                renderProducts(category);
            } else {
                console.error('❌ renderProducts не функция!');
            }

            // 5. Показываем уведомление
            showCategoryNotification('Показаны все товары 🎀');
        }

        // Уведомление
        function showCategoryNotification(message) {
            // Удаляем старое уведомление
            const oldNotification = document.querySelector('.category-notification');
            if (oldNotification) {
                oldNotification.remove();
            }

            const notification = document.createElement('div');
            notification.className = 'category-notification';
            notification.textContent = message;

            notification.style.cssText = `
                position: fixed;
                top: 100px;
                right: 20px;
                background: linear-gradient(135deg, #ff69b4, #ff1493);
                color: white;
                padding: 12px 20px;
                border-radius: 20px;
                font-size: 14px;
                font-weight: bold;
                z-index: 10000;
                box-shadow: 0 5px 15px rgba(255, 105, 180, 0.4);
                border: 3px solid white;
                animation: notificationSlideIn 0.3s ease;
            `;

            document.body.appendChild(notification);

            setTimeout(() => {
                notification.style.animation = 'notificationSlideOut 0.3s ease forwards';
                setTimeout(() => notification.remove(), 300);
            }, 1500);
        }

        // Упрощенное уведомление
        function showResetNotification() {
            // Удаляем предыдущее уведомление, если есть
            const existingNotification = document.querySelector('.reset-notification');
            if (existingNotification) {
                existingNotification.remove();
            }

            const notification = document.createElement('div');
            notification.className = 'reset-notification';
            notification.innerHTML = `
                <div style="display: flex; align-items: center; gap: 10px;">
                    <span style="font-size: 1.2em;">📦</span>
                    <span>Показаны все товары</span>
                </div>
            `;

            notification.style.cssText = `
                position: fixed;
                top: 120px;
                right: 20px;
                background: linear-gradient(135deg, #ff69b4, #ff1493);
                color: white;
                padding: 12px 18px;
                border-radius: 15px;
                font-size: 14px;
                font-weight: bold;
                z-index: 10000;
                box-shadow: 0 5px 15px rgba(255, 105, 180, 0.4);
                border: 2px solid white;
                animation: slideInRight 0.3s ease;
            `;

            document.body.appendChild(notification);

            // Автоматическое скрытие через 2 секунды
            setTimeout(() => {
                notification.style.animation = 'slideOutRight 0.3s ease forwards';
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.remove();
                    }
                }, 300);
            }, 2000);
        }
        // Функция сброса к категории "Все товары"
        function resetToAllProducts() {
            // Находим кнопку "Все товары"
            const allProductsBtn = document.querySelector('.category-btn[data-category="all"]');
            const categoryButtons = document.querySelectorAll('.category-btn');

            if (allProductsBtn) {
                // Убираем активный класс у всех кнопок
                categoryButtons.forEach(btn => {
                    btn.classList.remove('active');
                });

                // Добавляем активный класс кнопке "Все товары"
                allProductsBtn.classList.add('active');

                // Отображаем все товары
                renderProducts('all');

                // Показываем уведомление
                showCategoryResetNotification();
            }
        }

        // Уведомление о сбросе категории
        function showCategoryResetNotification() {
            const notification = document.createElement('div');
            notification.className = 'category-reset-notification';
            notification.innerHTML = `
                <div class="notification-content">
                    <span class="notification-icon">🎀</span>
                    <span class="notification-text">Показаны все товары</span>
                </div>
            `;

            notification.style.cssText = `
                position: fixed;
                top: 100px;
                right: 20px;
                background: linear-gradient(135deg, #ff69b4, #ff1493);
                color: white;
                padding: 15px 20px;
                border-radius: 20px;
                font-size: 1.1rem;
                font-weight: bold;
                z-index: 10000;
                box-shadow: 0 10px 25px rgba(255, 105, 180, 0.4);
                border: 3px solid white;
                animation: notificationSlideIn 0.5s ease, notificationSlideOut 0.5s ease 2s forwards;
            `;

            document.body.appendChild(notification);

            // Удаление уведомления
            setTimeout(() => {
                notification.remove();
            }, 2500);
        }

        // Создание частиц при клике на логотип
        function createLogoParticles(logoElement) {
            const rect = logoElement.getBoundingClientRect();
            const particles = ['💖', '✨', '🎀', '⭐', '🌟', '💕', '🌸'];
            const colors = ['#ff69b4', '#ff1493', '#c71585', '#db7093', '#ffb6c1'];

            for (let i = 0; i < 8; i++) {
                const particle = document.createElement('div');
                particle.className = 'logo-particle';
                particle.textContent = particles[Math.floor(Math.random() * particles.length)];
                particle.style.cssText = `
                    position: fixed;
                    left: ${rect.left + rect.width / 2}px;
                    top: ${rect.top + rect.height / 2}px;
                    font-size: ${Math.random() * 12 + 12}px;
                    color: ${colors[Math.floor(Math.random() * colors.length)]};
                    z-index: 10000;
                    pointer-events: none;
                    animation: logoParticleFloat 1.2s ease-out forwards;
                    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
                `;

                document.body.appendChild(particle);

                // Удаление частицы после анимации
                setTimeout(() => {
                    particle.remove();
                }, 1200);
            }
        }

        // Показ сообщения о переходе
        function showTransitionMessage() {
            const message = document.createElement('div');
            message.className = 'transition-message';
            message.textContent = 'Возвращаемся на главную... 💖';
            message.style.cssText = `
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                background: linear-gradient(135deg, #ff69b4, #ff1493);
                color: white;
                padding: 20px 30px;
                border-radius: 25px;
                font-size: 1.3rem;
                font-weight: bold;
                z-index: 10001;
                box-shadow: 0 15px 35px rgba(255, 105, 180, 0.5);
                border: 4px solid white;
                animation: messageAppear 0.5s ease, messageDisappear 0.5s ease 0.8s forwards;
            `;

            document.body.appendChild(message);

            // Удаление сообщения
            setTimeout(() => {
                message.remove();
            }, 1300);
        }

        // Запуск приложения
        init();

        init();
    </script>
</body>
</html>