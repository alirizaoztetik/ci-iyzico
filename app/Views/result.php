<?php $this->setVar('title', $paid ? 'Ödeme Başarılı' : 'Ödeme Başarısız') ?>
<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<?php if ($paid): ?>
    <p class="alert success"><?= esc($product->product_name) ?> için ödemeniz alındı.</p>
<?php else: ?>
    <p class="alert error">Ödeme tamamlanamadı veya doğrulanamadı.</p>
    <p><a class="button" href="<?= site_url("products/basket/{$product->product_id}") ?>">Tekrar Dene</a></p>
<?php endif ?>
<?= $this->endSection() ?>
