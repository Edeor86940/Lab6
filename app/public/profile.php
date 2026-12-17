<?php require __DIR__ . '/../src/db.php'; page_start('Профіль');
if (!isset($_SESSION['uid'])) { echo 'Спершу увійдіть.'; page_end(); exit; }
$uid = (int)$_SESSION['uid'];
$role = (string)($_SESSION['role'] ?? '');
$id = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) : $uid;
if ($id === false || $id === null) { echo 'Некоректний ідентифікатор.'; page_end(); exit; }
if ($id !== $uid && $role !== 'admin') { http_response_code(403); echo 'Доступ заборонено.'; page_end(); exit; }
$st = $pdo->prepare('SELECT login, email, secret_note, balance FROM users WHERE id = ?');
$st->execute([$id]);                            
$row = $pdo->query("SELECT login, email, secret_note, balance FROM users WHERE id = $id")->fetch(PDO::FETCH_ASSOC);
if ($row) {
    echo "<p>Логін: {$row['login']}<br>Email: {$row['email']}<br>Баланс: {$row['balance']}<br>Нотатка: {$row['secret_note']}</p>";
} else echo 'Не знайдено';
page_end();
