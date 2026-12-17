<?php require __DIR__ . '/../src/db.php'; page_start('Переказ коштів');
if (!isset($_SESSION['uid'])) { echo 'Спершу увійдіть.'; page_end(); exit; }
$uid = (int)$_SESSION['uid'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $to = filter_var($_POST['to'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $amount = v_amount((string)($_POST['amount'] ?? ''));
    if ($to === false || $to === null) {
        echo 'Некоректний ID отримувача.';
    } elseif ($to === $uid) {
        echo 'Не можна переказати кошти самому собі.';
    } elseif ($amount === null) {
        echo 'Некоректна сума переказу (дозволено від 0.01 до 999999.99).';
    } else {
        try {
            $pdo->beginTransaction();
            $chkRec = $pdo->prepare('SELECT id FROM users WHERE id = ? FOR UPDATE');
            $chkRec->execute([$to]);
            if (!$chkRec->fetchColumn()) {
                $pdo->rollBack();
                echo 'Отримувача не знайдено.';
            } else {
                $dec = $pdo->prepare('UPDATE users SET balance = balance - ? WHERE id = ? AND balance >= ?');
                $dec->execute([$amount, $uid, $amount]);
                if ($dec->rowCount() === 0) {
                    $pdo->rollBack();
                    echo 'Недостатньо коштів на балансі.';
                } else {
                    $inc = $pdo->prepare('UPDATE users SET balance = balance + ? WHERE id = ?');
                    $inc->execute([$amount, $to]);
                    $pdo->commit();
                    echo 'Переказано ' . h($amount) . ' користувачу #' . h((string)$to);
                }
            }
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('Transfer error: ' . $e->getMessage());
            echo 'Помилка під час виконання переказу.';
        }
    }
}
$stBal = $pdo->prepare('SELECT balance FROM users WHERE id = ?');
$stBal->execute([$uid]);
$bal = $stBal->fetchColumn();
?>
<p>Ваш баланс: <?= h((string)$bal) ?></p>
<form method="post">
  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
  Кому (ID): <input name="to"> Сума: <input name="amount"> <button>Надіслати</button>
</form>
<?php page_end(); ?>