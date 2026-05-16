<?php

namespace App\Services;

use GuzzleHttp\Client;

class PriceService
{
    protected Client $client;

    public function __construct()
    {
        $this->client = new Client();
    }

    public function getEthUsdPrice(): float
    {
        try {
            $url = env('COINGECKO_API_URL', 'https://api.coingecko.com/api/v3/simple/price?ids=ethereum&vs_currencies=usd');
            $resp = $this->client->get($url);
            $data = json_decode($resp->getBody()->getContents(), true);
            return (float) ($data['ethereum']['usd'] ?? 0);
        } catch (\Exception $e) {
            return 0;
        }
    }
}
