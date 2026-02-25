<?php
require_once __DIR__ . '/includes/db.php';
$user = $_SESSION['user'];

if ($_POST) {
    $stmt = $pdo->prepare(
        "INSERT INTO requests (user_id,room,start_date,payment_method) VALUES (?,?,?,?)"
    );
    $stmt->execute([
        $user['id'],
        $_POST['room'],
        $_POST['date'],
        $_POST['payment']
    ]);
    header("Location: cabinet.php");
}
?>
<form method="post">
    <select name="room">
        <option>Банкетный зал 1</option>
        <option>Банкетный зал 2</option>
    </select>
    <input type="date" name="date" required>
    <select name="payment">
        <option>Карта</option>
        <option>Наличные</option>
    </select>
    <button>Отправить заявку</button>
</form>