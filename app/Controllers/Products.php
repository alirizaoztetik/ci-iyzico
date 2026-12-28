<?php

namespace App\Controllers;

use App\Libraries\IyzicoPayment;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Products extends BaseController
{
    public function index(): string
    {
        return view('products', ['products' => model(ProductModel::class)->findAll()]);
    }

    /**
     * Ürünü ve iyzico ödeme formunu gösterir.
     */
    public function basket(int $id): string
    {
        $product = $this->findProduct($id);
        $payment = new IyzicoPayment();
        $form    = null;
        $error   = null;

        if ($payment->isConfigured()) {
            $result = $payment->initialize($product, site_url("products/callback/{$id}"), $this->request->getIPAddress());

            if ($result->getStatus() === 'success') {
                $form = $result->getCheckoutFormContent();
            } else {
                $error = $result->getErrorMessage() ?? 'Ödeme formu başlatılamadı.';
            }
        } else {
            $error = 'iyzico API anahtarları tanımlı değil. .env dosyasına iyzico.apiKey ve iyzico.secretKey değerlerini ekleyin.';
        }

        return view('basket', ['product' => $product, 'form' => $form, 'error' => $error]);
    }

    /**
     * iyzico ödeme tamamlandığında müşteriyi token ile bu adrese gönderir.
     */
    public function callback(int $id): string
    {
        $product = $this->findProduct($id);
        $token   = $this->request->getPost('token');
        $paid    = false;

        if (is_string($token) && $token !== '') {
            $payment = new IyzicoPayment();
            $paid    = $payment->isPaid($payment->retrieve($token), $product);
        }

        // $paid true ise ödeme alınmıştır: siparişi burada kaydedin.
        // Aynı token birden fazla kez gelebilir, siparişi yalnızca bir kez onaylayın.

        return view('result', ['product' => $product, 'paid' => $paid]);
    }

    private function findProduct(int $id): object
    {
        return model(ProductModel::class)->find($id)
            ?? throw PageNotFoundException::forPageNotFound('Ürün bulunamadı.');
    }
}
