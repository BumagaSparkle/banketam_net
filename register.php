<?php
require_once __DIR__ . '/includes/db.php';

if ($_POST) {
    if (!preg_match('/^[a-zA-Z0-9]{6,}$/', $_POST['login'])) {
        $error = 'Логин минимум 6 символов (латиница и цифры)';
    } elseif (strlen($_POST['password']) < 8) {
        $error = 'Пароль минимум 8 символов';
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE login=?");
        $check->execute([$_POST['login']]);

        if ($check->fetch()) {
            $error = 'Логин уже существует';
        } else {
            $stmt = $pdo->prepare(
                "INSERT INTO users (login,password,full_name,phone,email)
                 VALUES (?,?,?,?,?)"
            );
            $stmt->execute([
                $_POST['login'],
                password_hash($_POST['password'], PASSWORD_DEFAULT),
                $_POST['fio'],
                $_POST['phone'],
                $_POST['email']
            ]);
            header('Location: login.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="form-wrapper">
    <h2>Регистрация</h2>

    <?php if (!empty($error)): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="form-group"><label>Логин</label><input name="login" required></div>
        <div class="form-group"><label>Пароль</label><input type="password" name="password" required></div>
        <div class="form-group"><label>ФИО</label><input name="fio" required></div>
        <div class="form-group"><label>Телефон</label><input name="phone" required></div>
        <div class="form-group"><label>Email</label><input type="email" name="email" required></div>

        <button class="btn">Зарегистрироваться</button>
    </form>

    <div class="form-link">
        <a href="login.php">Уже зарегистрированы? Войти</a>
    </div>
</div>

</body>
</html>