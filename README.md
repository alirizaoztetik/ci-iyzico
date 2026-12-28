# CodeIgniter 4 - iyzico Ödeme API Kullanım Örneği

Bu örnek basit bir zemin üzerine hazırlanmış olup paylaşıma sunulmuştur. Örneği inceleyerek kendi sistemlerinize uyarlayabilirsiniz.

**Gereksinimler:** PHP 8.2+, MySQL/MariaDB, Composer

## Kurulum

```bash
composer install
cp env .env
```

1. `iyzico` adında boş bir veritabanı oluşturun ve bağlantı bilgilerini `.env` dosyasına yazın.
2. [iyzico test hesabınızdaki](https://sandbox-merchant.iyzipay.com/) API anahtarlarını `iyzico.apiKey` ve `iyzico.secretKey` değerlerine girin.
3. Tabloyu ve örnek ürünü oluşturup uygulamayı başlatın:

```bash
php spark migrate
php spark db:seed ProductSeeder
php spark serve
```

Uygulama http://localhost:8080 adresinde açılır.

## İncelemeniz gereken dosyalar

| Dosya | Açıklama |
|---|---|
| `app/Libraries/IyzicoPayment.php` | Ödeme formunu başlatır, ödeme sonucunu doğrular |
| `app/Controllers/Products.php` | Ürün listesi, ödeme formu ve ödeme dönüşü |
| `app/Config/Iyzico.php` | API ayarları |
| `app/Config/Routes.php` | Adres tanımları |
| `app/Database` | Örnek ürün tablosu ve verisi |

Müşteri bilgileri örnek amaçlı sabit yazılmıştır; `IyzicoPayment::buildRequest()` içinde kendi verilerinizle değiştirin.

Ödeme dönüşünde iyzico'nun imzası, ürün kodu ve tutar kontrol edilir. Siparişi yalnızca bu kontrol başarılıysa onaylayın.

## iyzico bilgileri

- API dokümanı: https://docs.iyzico.com/
- Test hesabı: https://sandbox-merchant.iyzipay.com/

## Test

```bash
composer test
```
