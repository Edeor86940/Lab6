<?php require __DIR__ . '/../src/db.php'; page_start('Вхід');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $login = v_login((string)($_POST['login'] ?? ''));
    $pass  = (string)($_POST['password'] ?? '');
    if ($login !== null && $pass !== '') {
        $stmt = $pdo->prepare('SELECT id, login, password_hash FROM users WHERE login = ?');
        $stmt->execute([$login]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        $row = false;
    }
    if ($row && password_verify($pass, (string)($row['password_hash'] ?? ''))) {
        session_regenerate_id(true);
        $params = session_get_cookie_params();
        setcookie(session_name(), session_id(), [
            'expires'  => 0,
            'path'     => $params['path'] ?: '/',
            'domain'   => $params['domain'] ?: '',
            'secure'   => (bool)$params['secure'],
            'httponly' => true,
            'samesite' => $params['samesite'] ?: 'Lax',
        ]);
        $_SESSION['uid'] = (int)$row['id'];
        $_SESSION['login'] = (string)$row['login'];
        echo 'Вітаю, ' . h((string)$row['login']) . '!';
    } else {
        echo 'Невірний логін або пароль';
    }
}
?>
<form method="post">
  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
  Логін: <input name="login"> Пароль: <input name="password" type="password">
  <button>Увійти</button>
</form>
<?php page_end(); ?>