<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Anahtarları .env dosyasında tanımlayın (iyzico.apiKey, iyzico.secretKey).
 */
class Iyzico extends BaseConfig
{
    public string $apiKey = '';

    public string $secretKey = '';

    /** Canlı ortam: https://api.iyzipay.com */
    public string $baseURL = 'https://sandbox-api.iyzipay.com';
}
