<?php $this->setVar('title', 'iyzico Ödeme API Kullanım Örneği') ?>
<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<p>
    Bu örnek basit bir zemin üzerine hazırlanmış olup paylaşıma sunulmuştur.
    Örneği inceleyerek kendi sistemlerinize uyarlayabilirsiniz.
</p>

<h2>İncelemeniz gereken dosyalar</h2>
<ul>
    <li><code>.env</code> - Veritabanı ve iyzico API bilgileri (<code>env</code> dosyasından kopyalayın)</li>
    <li><code>app/Libraries/IyzicoPayment.php</code> - Ödeme formunu başlatan ve sonucu doğrulayan sınıf</li>
    <li><code>app/Controllers/Products.php</code> - Ürün listesi, ödeme formu ve ödeme dönüşü</li>
    <li><code>app/Config/Routes.php</code> - Adres tanımları</li>
    <li><code>app/Database</code> - Örnek ürün tablosu ve verisi</li>
</ul>

<h2>iyzico bilgileri</h2>
<ul>
    <li><a href="https://docs.iyzico.com/" target="_blank" rel="noopener">API dokümanı</a></li>
    <li><a href="https://sandbox-merchant.iyzipay.com/" target="_blank" rel="noopener">Test hesabı ve API anahtarları</a></li>
</ul>

<p><a class="button" href="<?= site_url('products') ?>">Örnek ödeme sayfası</a></p>
<?= $this->endSection() ?>
