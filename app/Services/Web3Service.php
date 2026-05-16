<?php

namespace App\Services;

use Web3\Web3;
use Web3\Contract;
use Web3\Providers\HttpProvider;
use Web3\RequestManagers\HttpRequestManager;

class Web3Service
{
    protected Web3 $web3;
    protected Contract $contract;

    public function __construct()
    {
        $url = env('ALCHEMY_URL');
        $this->web3 = new Web3(new HttpProvider(new HttpRequestManager($url)));

        $abi = json_decode(file_get_contents(base_path('resources/abi/TestToken.json')), true);
        $address = env('SMART_CONTRACT_ADDRESS');
        $this->contract = new Contract($this->web3->provider, $abi);
        $this->contract->at($address);
    }

    public function balanceOf(string $wallet): string
    {
        $balance = '0';
        $this->contract->call('balanceOf', $wallet, function ($err, $result) use (&$balance) {
            if ($err) return;
            if (isset($result['balance'])) {
                $balance = $result['balance']->toString();
            } elseif (isset($result[0])) {
                $balance = $result[0]->toString();
            }
        });
        return $balance;
    }

    public function withdrawDividend(string $wallet): string
    {
        $txHash = '';
        // Note: In a real dashboard, the user would sign this in MetaMask.
        // This is a placeholder for backend-triggered transactions if needed.
        return '0x...'; 
    }
}
