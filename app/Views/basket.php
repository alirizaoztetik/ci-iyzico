<?php $this->setVar('title', $product->product_name) ?>
<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<p><?= esc($product->product_description) ?></p>
<p>Ödenecek tutar: <strong><?= number_format((float) $product->product_amount, 2, ',', '.') ?> TL</strong></p>

<?php if ($error !== null): ?>
    <p class="alert error"><?= esc($error) ?></p>
<?php else: ?>
    <div id="iyzipay-checkout-form" class="responsive"></div>
    <?= $form // iyzico'nun ödeme formunu yükleyen script ?>
<?php endif ?>
<?= $this->endSection() ?>
