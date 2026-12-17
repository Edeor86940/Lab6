<?php require __DIR__ . '/../src/db.php'; page_start('Пошук студентів');
$q = trim((string)($_GET['q'] ?? ''));
?>
<form method="get"><input name="q" value="<?= h($q) ?>"> <button>Шукати</button></form>
<?php
if ($q !== '') {
    if (mb_strlen($q, 'UTF-8') > 50 || preg_match('/[\x00-\x1F\x7F]/u', $q)) {
        echo '<p>Некоректний пошуковий запит (дозволено до 50 символів).</p>';
    } else {
        echo '<p>Результати для: ' . h($q) . '</p>';
        $like = '%' . addcslashes($q, '%_\\') . '%';
        $stmt = $pdo->prepare('SELECT id, full_name, group_name, email FROM students WHERE full_name LIKE ?');
        $stmt->execute([$like]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo '<table border="1"><tr><th>ID</th><th>ПІБ</th><th>Група</th><th>Email</th></tr>';
        foreach ($rows as $r) {
            echo '<tr><td>' . h((string)$r['id']) . '</td><td>' . h((string)$r['full_name'])
               . '</td><td>' . h((string)$r['group_name']) . '</td><td>' . h((string)$r['email']) . '</td></tr>';
        }
        echo '</table>';
    }
}
page_end(); ?>