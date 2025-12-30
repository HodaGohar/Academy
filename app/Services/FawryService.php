<?php
namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Str;

class FawryService
{
    protected $client;
    protected $baseUrl;
    protected $merchantCode;
    protected $securityKey;

    public function __construct()
    {
        $this->merchantCode = config('services.fawry.merchant_code');
        $this->securityKey = config('services.fawry.security_key');
        $this->baseUrl = config('services.fawry.mode') === 'sandbox'
            ? config('services.fawry.sandbox_url')
            : config('services.fawry.live_url');

        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'timeout' => 30,
        ]);
    }

    public function initiatePayment(array $data)
    {
        $merchantRefNum = Str::uuid()->toString();
        $signature = hash('sha256',
            $this->merchantCode .
            $merchantRefNum .
            $data['customer_profile_id'] .
            $data['payment_method'] .
            number_format($data['amount'], 2, '.', '') .
            $data['description'] .
            $this->securityKey
        );

        $response = $this->client->post('ECommerceWeb/Fawry/payments/charge', [
            'json' => [
                'merchantCode' => $this->merchantCode,
                'merchantRefNum' => $merchantRefNum,
                'customerProfileId' => $data['customer_profile_id'],
                'customerMobile' => $data['customer_mobile'],
                'customerEmail' => $data['customer_email'],
                'paymentMethod' => $data['payment_method'],
                'amount' => number_format($data['amount'], 2, '.', ''),
                'currencyCode' => 'EGP',
                'description' => $data['description'],
                'chargeItems' => $data['items'],
                'signature' => $signature,
                'language' => 'en',
            ],
        ]);

        return json_decode($response->getBody(), true);
    }

    public function verifyPayment($merchantRefNum, $fawryRefNumber)
    {
        $signature = hash('sha256',
            $this->merchantCode .
            $merchantRefNum .
            $fawryRefNumber .
            $this->securityKey
        );

        $response = $this->client->get('ECommerceWeb/Fawry/payments/status', [
            'query' => [
                'merchantCode' => $this->merchantCode,
                'merchantRefNumber' => $merchantRefNum,
                'fawryRefNumber' => $fawryRefNumber,
                'signature' => $signature,
            ],
        ]);

        return json_decode($response->getBody(), true);
    }
}
