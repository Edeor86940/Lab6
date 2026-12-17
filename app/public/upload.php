<?php require __DIR__ . '/../src/db.php'; page_start('Завантаження файлів');
$storageDir = __DIR__ . '/../storage/uploads';
@mkdir($storageDir, 0750, true);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['f'])) {
    csrf_check();
    $file = $_FILES['f'];
    $allowedExt = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'pdf' => 'application/pdf'];
    $ext = strtolower(pathinfo((string)($file['name'] ?? ''), PATHINFO_EXTENSION));
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK && is_string($file['tmp_name'] ?? null))
        ? $finfo->file($file['tmp_name'])
        : false;
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        echo 'Помилка завантаження файлу.';
    } elseif (($file['size'] ?? 0) <= 0 || ($file['size'] ?? 0) > 1048576) {
        echo 'Файл має бути не більшим за 1 МБ.';
    } elseif (!isset($allowedExt[$ext]) || $mime !== $allowedExt[$ext]) {
        echo 'Дозволені лише файли JPG, PNG та PDF.';
    } else {
        $safeName = bin2hex(random_bytes(16)) . '.' . $ext;
        if (move_uploaded_file($file['tmp_name'], $storageDir . '/' . $safeName)) {
            echo 'Файл завантажено безпечно: ' . h($safeName);
        } else {
            echo 'Не вдалося зберегти файл.';
        }
    }
}
?>
<form method="post" enctype="multipart/form-data">
  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
  <input type="file" name="f" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf">
  <button>Завантажити</button>
</form>
<?php page_end(); ?>