<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Банкетам.Нет</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .slider-css {
    position: relative;
    width: 900px;
    height: 400px;
    margin: 40px auto;
    overflow: hidden;
    border: 3px solid #DAA520;
    border-radius: 8px;
}

.slides-css {
    display: flex;
    width: 100%;
    animation: slide-animation 12s infinite;
}

.slide-css {
    width: 100%;
    flex-shrink: 0;
}

.slide-css img {
    width: 100%;
    height: 400px;
    object-fit: cover;
}

@keyframes slide-animation {
    0%, 20%   { transform: translateX(0%); }
    25%, 45%  { transform: translateX(-100%); }
    50%, 70%  { transform: translateX(-200%); }
    75%, 95%  { transform: translateX(-300%); }
    100%      { transform: translateX(0%); }
}

.slider-css input[type="radio"],
.nav-css { display: none; }

    </style>
</head>
<body>

<header class="header">
    <div class="container">
        <h1>Банкетам.Нет</h1>
        <p class="subtitle">Бронирование помещений для банкетов</p>

        <nav class="nav">
            <a href="login.php">Войти</a>
            <a href="register.php">Регистрация</a>
            <a href="request.php">Оформить заявку</a>
            <a href="admin.php">Панель Администратора</a>
        </nav>
    </div>
</header>

<div class="slider-css">
    <input type="radio" name="slider" id="slide1" checked>
    <input type="radio" name="slider" id="slide2">
    <input type="radio" name="slider" id="slide3">
    <input type="radio" name="slider" id="slide4">

    <div class="slides-css">
        <div class="slide-css"><img src="img/slider/slide1.jpg" alt="Slide 1"></div>
        <div class="slide-css"><img src="img/slider/slide2.jpg" alt="Slide 2"></div>
        <div class="slide-css"><img src="img/slider/slide3.jpg" alt="Slide 3"></div>
        <div class="slide-css"><img src="img/slider/slide4.jpg" alt="Slide 4"></div>
    </div>

    <div class="nav-css">
        <label for="slide1" class="prev">&#10094;</label>
        <label for="slide2" class="prev">&#10094;</label>
        <label for="slide3" class="prev">&#10094;</label>
        <label for="slide4" class="prev">&#10094;</label>

        <label for="slide1" class="next">&#10095;</label>
        <label for="slide2" class="next">&#10095;</label>
        <label for="slide3" class="next">&#10095;</label>
        <label for="slide4" class="next">&#10095;</label>
    </div>
</div>

<main class="container">
    <section>
        <h2>О нас</h2>
        <p>
            Банкетам.Нет. Бронирование помещений для банкетов: зал, ресторан, летняя веранда, закрытая веранда
        </p>
    </section>

    <section>
        <h3>Наши преимущества</h3>
        <ul>
            <li>Банкетные залы</li>
            <li>Гибкий выбор дат</li>
            <li>Разные способы оплаты</li>
            <li>Контроль заявок через личный кабинет</li>
        </ul>
    </section>
</main>

<footer class="footer">
    <p class="help-text">© 2026. Все права защищены.</p>
</footer>

</body>
</html>