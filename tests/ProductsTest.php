<?php

namespace Tests;

use App\Database\Seeds\ProductSeeder;
use App\Libraries\IyzicoPayment;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Config\Iyzico;
use Iyzipay\Model\CheckoutForm;

final class ProductsTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';
    protected $seed      = ProductSeeder::class;

    private function product(): object
    {
        return (object) ['product_id' => 1, 'product_code' => 'PR53335', 'product_name' => 'Test Ürün', 'product_amount' => '1500.00'];
    }

    private function payment(): IyzicoPayment
    {
        $config            = new Iyzico();
        $config->apiKey    = 'key';
        $config->secretKey = 'secret';

        return new IyzicoPayment($config);
    }

    private function paidForm(): CheckoutForm
    {
        $form = new CheckoutForm();
        $form->setPaymentStatus('SUCCESS');
        $form->setPaymentId('10');
        $form->setCurrency('TRY');
        $form->setBasketId('PR53335');
        $form->setConversationId('c1');
        $form->setPaidPrice(1500.0);
        $form->setPrice(1500.0);
        $form->setToken('t1');
        $form->setSignature(hash_hmac('sha256', 'SUCCESS:10:TRY:PR53335:c1:1500:1500:t1', 'secret'));

        return $form;
    }

    public function testPagesOpen(): void
    {
        $this->get('/')->assertOK();
        $this->get('products')->assertSee('Test Ürün');
    }

    public function testBasketWarnsWhenKeysAreMissing(): void
    {
        $result = $this->get('products/basket/1');

        $result->assertOK();
        $result->assertSee('API anahtarları tanımlı değil');
    }

    public function testUnknownProductIsNotFound(): void
    {
        $this->expectException(PageNotFoundException::class);

        $this->get('products/basket/99');
    }

    public function testCallbackWithoutTokenFails(): void
    {
        $this->post('products/callback/1')->assertSee('Ödeme Başarısız');
    }

    public function testRequestContainsProductAndCallback(): void
    {
        $json = json_decode($this->payment()->buildRequest($this->product(), 'http://example.com/cb', '127.0.0.1')->toJsonString(), true);

        $this->assertSame('PR53335', $json['basketId']);
        $this->assertSame('http://example.com/cb', $json['callbackUrl']);
        $this->assertSame(1500.0, (float) $json['price']);
        $this->assertSame(1500.0, (float) $json['basketItems'][0]['price']);
    }

    public function testVerifiedPaymentIsAccepted(): void
    {
        $this->assertTrue($this->payment()->isPaid($this->paidForm(), $this->product()));
    }

    public function testForgedOrMismatchedPaymentIsRejected(): void
    {
        $forged = $this->paidForm();
        $forged->setSignature('x');
        $this->assertFalse($this->payment()->isPaid($forged, $this->product()));

        $failed = $this->paidForm();
        $failed->setPaymentStatus('FAILURE');
        $this->assertFalse($this->payment()->isPaid($failed, $this->product()));

        $other               = $this->product();
        $other->product_code = 'OTHER';
        $this->assertFalse($this->payment()->isPaid($this->paidForm(), $other));

        $expensive                 = $this->product();
        $expensive->product_amount = '9999.00';
        $this->assertFalse($this->payment()->isPaid($this->paidForm(), $expensive));
    }
}
