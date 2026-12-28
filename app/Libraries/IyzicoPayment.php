<?php

namespace App\Libraries;

use Config\Iyzico;
use Iyzipay\Model\Address;
use Iyzipay\Model\BasketItem;
use Iyzipay\Model\BasketItemType;
use Iyzipay\Model\Buyer;
use Iyzipay\Model\CheckoutForm;
use Iyzipay\Model\CheckoutFormInitialize;
use Iyzipay\Model\Currency;
use Iyzipay\Model\Locale;
use Iyzipay\Model\PaymentGroup;
use Iyzipay\Options;
use Iyzipay\Request\CreateCheckoutFormInitializeRequest;
use Iyzipay\Request\RetrieveCheckoutFormRequest;

/**
 * iyzico ödeme formunu başlatır ve ödeme sonucunu doğrular.
 */
class IyzicoPayment
{
    private readonly Iyzico $config;

    public function __construct(?Iyzico $config = null)
    {
        $this->config = $config ?? config(Iyzico::class);
    }

    public function isConfigured(): bool
    {
        return $this->config->apiKey !== '' && $this->config->secretKey !== '';
    }

    /**
     * Ürün için ödeme formunu başlatır.
     */
    public function initialize(object $product, string $callbackUrl, string $ip): CheckoutFormInitialize
    {
        return CheckoutFormInitialize::create($this->buildRequest($product, $callbackUrl, $ip), $this->options());
    }

    public function buildRequest(object $product, string $callbackUrl, string $ip): CreateCheckoutFormInitializeRequest
    {
        $request = new CreateCheckoutFormInitializeRequest();
        $request->setLocale(Locale::TR);
        $request->setConversationId(bin2hex(random_bytes(8))); // Her istek için benzersiz olmalıdır.
        $request->setPrice($product->product_amount);          // Sepet tutarı
        $request->setPaidPrice($product->product_amount);      // Karttan çekilecek tutar
        $request->setCurrency(Currency::TL);
        $request->setBasketId($product->product_code);         // Ödeme sonucunda geri döner.
        $request->setPaymentGroup(PaymentGroup::PRODUCT);
        $request->setCallbackUrl($callbackUrl);

        // Örnek müşteri: gerçek projede sipariş veren kullanıcının bilgileri kullanılmalıdır.
        $buyer = new Buyer();
        $buyer->setId('1');
        $buyer->setName('Müşteri Adı');
        $buyer->setSurname('Müşteri Soyadı');
        $buyer->setGsmNumber('+905350000000');
        $buyer->setEmail('test@example.com');
        $buyer->setIdentityNumber('11111111111');
        $buyer->setLastLoginDate(date('Y-m-d H:i:s'));
        $buyer->setRegistrationDate(date('Y-m-d H:i:s'));
        $buyer->setRegistrationAddress('Örnek Mah. No:1');
        $buyer->setIp($ip);
        $buyer->setCity('Bursa');
        $buyer->setCountry('Turkey');
        $buyer->setZipCode('16000');
        $request->setBuyer($buyer);

        $address = new Address();
        $address->setContactName('Müşteri Adı Soyadı');
        $address->setCity('Bursa');
        $address->setCountry('Turkey');
        $address->setAddress('Örnek Mah. No:1');
        $address->setZipCode('16000');
        $request->setShippingAddress($address);
        $request->setBillingAddress($address);

        // Birden fazla ürün eklenebilir; ürün fiyatlarının toplamı sepet tutarına eşit olmalıdır.
        $item = new BasketItem();
        $item->setId($product->product_code);
        $item->setName($product->product_name);
        $item->setCategory1('Örnek Kategori');
        $item->setItemType(BasketItemType::PHYSICAL);
        $item->setPrice($product->product_amount);
        $request->setBasketItems([$item]);

        return $request;
    }

    /**
     * iyzico'dan dönen token ile ödemenin sonucunu sorgular.
     */
    public function retrieve(string $token): CheckoutForm
    {
        $request = new RetrieveCheckoutFormRequest();
        $request->setLocale(Locale::TR);
        $request->setToken($token);

        return CheckoutForm::retrieve($request, $this->options());
    }

    /**
     * Ödeme başarılı mı, yanıt gerçekten iyzico'dan mı geldi ve bu ürüne mi ait?
     */
    public function isPaid(CheckoutForm $form, object $product): bool
    {
        return $form->getPaymentStatus() === 'SUCCESS'
            && hash_equals($this->sign($form), (string) $form->getSignature())
            && $form->getBasketId() === $product->product_code
            && (float) $form->getPrice() === (float) $product->product_amount;
    }

    private function sign(CheckoutForm $form): string
    {
        return hash_hmac('sha256', implode(':', [
            $form->getPaymentStatus(),
            $form->getPaymentId(),
            $form->getCurrency(),
            $form->getBasketId(),
            $form->getConversationId(),
            $form->getPaidPrice(),
            $form->getPrice(),
            $form->getToken(),
        ]), $this->config->secretKey);
    }

    private function options(): Options
    {
        $options = new Options();
        $options->setApiKey($this->config->apiKey);
        $options->setSecretKey($this->config->secretKey);
        $options->setBaseUrl($this->config->baseURL);

        return $options;
    }
}
