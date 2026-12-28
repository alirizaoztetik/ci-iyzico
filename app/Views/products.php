<?php $this->setVar('title', 'Ürünler') ?>
<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="cards">
    <?php foreach ($products as $product): ?>
        <div class="card">
            <h2><?= esc($product->product_name) ?></h2>
            <p><?= esc($product->product_description) ?></p>
            <p><strong><?= number_format((float) $product->product_amount, 2, ',', '.') ?> TL</strong></p>
            <a class="button" href="<?= site_url("products/basket/{$product->product_id}") ?>">Satın Al</a>
        </div>
    <?php endforeach ?>
</div>
<?= $this->endSection() ?>
