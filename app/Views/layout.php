<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> - iyzico Örneği</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
    <header>
        <a href="<?= site_url('/') ?>">CodeIgniter 4 - iyzico Örneği</a>
        <a href="<?= site_url('products') ?>">Ürünler</a>
    </header>
    <main>
        <h1><?= esc($title) ?></h1>
        <?= $this->renderSection('content') ?>
    </main>
</body>
</html>
