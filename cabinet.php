<?php
require_once __DIR__ . '/includes/db.php';
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];

$requestsStmt = $pdo->prepare("SELECT * FROM requests WHERE user_id = ? ORDER BY created_at DESC");
$requestsStmt->execute([$user['id']]);
$requests = $requestsStmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Личный кабинет</title>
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

<div class="container">
    <h2>Добро пожаловать, <?= htmlspecialchars($user['full_name']) ?></h2>

    <div class="slider-css">
        <input type="radio" name="slider" id="slide1" checked>
        <input type="radio" name="slider" id="slide2">
        <input type="radio" name="slider" id="slide3">
        <input type="radio" name="slider" id="slide4">

        <div class="slides-css">
            <div class="slide-css"><img src="img/slider/slide1.jpg" alt=""></div>
            <div class="slide-css"><img src="img/slider/slide2.jpg" alt=""></div>
            <div class="slide-css"><img src="img/slider/slide3.jpg" alt=""></div>
            <div class="slide-css"><img src="img/slider/slide4.jpg" alt=""></div>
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

    <h3>Мои заявки</h3>
    <?php if(count($requests) === 0): ?>
        <p>Вы пока не оставляли заявок.</p>
    <?php else: ?>
        <?php foreach($requests as $r): ?>
            <div class="card">
                <p><strong>Зал:</strong> <?= htmlspecialchars($r['room']) ?></p>
                <p><strong>Дата:</strong> <?= htmlspecialchars($r['start_date']) ?></p>
                <p><strong>Статус:</strong> <?= htmlspecialchars($r['status']) ?></p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <h3>Оставить новую заявку</h3>
    <form method="post" action="request.php">
        <div class="form-group">
            <label>Выберите зал</label>
            <select name="room" required>
                <option>Банкетный зал №1</option>
                <option>Банкетный зал №2</option>
            </select>
        </div>
        <div class="form-group">
            <label>Дата</label>
            <input type="date" name="date" required>
        </div>
        <div class="form-group">
            <label>Способ оплаты</label>
            <select name="payment" required>
                <option>Карта</option>
                <option>Наличные</option>
            </select>
        </div>
        <button class="btn">Отправить заявку</button>
    </form>

</div>
</body>
</html>