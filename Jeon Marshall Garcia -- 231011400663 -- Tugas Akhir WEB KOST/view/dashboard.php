<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kost</title>
    <link rel="stylesheet" href="view/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Data Kost</h1>
        </div>

        <?php require_once __DIR__ . '/notifikasi.php'; ?>

        <?php if ($edit_kamar !== null): ?>
        <div class="grid-kamar is-editing">
            <?php require_once __DIR__ . '/form_kamar.php'; ?>
            <?php require_once __DIR__ . '/tabel_kamar.php'; ?>
        </div>
        <?php else: ?>
            <?php require_once __DIR__ . '/tabel_kamar.php'; ?>
        <?php endif; ?>

        <?php if ($edit_kamar === null): ?>
            <?php require_once __DIR__ . '/form_penghuni.php'; ?>
        <?php endif; ?>

        <?php require_once __DIR__ . '/tabel_penghuni.php'; ?>
    </div>
</body>
</html>
