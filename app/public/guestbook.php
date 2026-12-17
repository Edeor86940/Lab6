<?php require __DIR__ . '/../src/db.php'; page_start('Гостьова книга');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $author = preg_replace('/[\x00-\x1F\x7F]/u', '', trim((string)($_POST['author'] ?? '')));
    $body   = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', trim((string)($_POST['body'] ?? '')));
    $aLen   = mb_strlen($author, 'UTF-8');
    $bLen   = mb_strlen($body, 'UTF-8');
    if ($aLen < 2 || $aLen > 50 || $bLen < 1 || $bLen > 500) {
        echo "<p>Ім'я має бути 2–50 символів, повідомлення — 1–500 символів.</p>";
    } else {
        $st = $pdo->prepare('INSERT INTO messages (author, body) VALUES (?, ?)');
        $st->execute([$author, $body]);
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}
?>
<form method="post">
  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
  Ім'я: <input name="author"><br><textarea name="body" rows="3" cols="40"></textarea><br><button>Надіслати</button>
</form><hr>
<?php
foreach ($pdo->query('SELECT author, body, created_at FROM messages ORDER BY id DESC') as $m) {
    echo '<p><b>' . h((string)$m['author']) . '</b> (' . h((string)$m['created_at']) . '):<br>'
       . nl2br(h((string)$m['body'])) . '</p>';
}
page_end(); ?>