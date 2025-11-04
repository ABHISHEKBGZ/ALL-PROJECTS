<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class RazorpayXService
{
    private $key_id;
    private $key_secret;
    private $account_no;

    public function __construct()
    {
        $this->key_id = config('services.razorpayx.key_id');
        $this->key_secret = config('services.razorpayx.key_secret');
        $this->account_no = config('services.razorpayx.account_no');
    }

    public function createFundAccount($workperson)
    {
        $response = Http::withBasicAuth($this->key_id, $this->key_secret)
            ->post('https://api.razorpay.com/v1/fund_accounts', [
                'contact' => [
                    'name' => $workperson->name,
                    'email' => $workperson->email,
                    'contact' => $workperson->phone,
                    'type' => 'employee'
                ],
                'account_type' => 'bank_account',
                'bank_account' => [
                    'name' => $workperson->bank_account_name,
                    'ifsc' => $workperson->bank_ifsc,
                    'account_number' => $workperson->bank_account_number
                ]
            ]);

        return $response->json();
    }

    public function sendPayout($fundAccountId, $amount, $reference)
    {
        $response = Http::withBasicAuth($this->key_id, $this->key_secret)
            ->post('https://api.razorpay.com/v1/payouts', [
                'account_number' => $this->account_no,
                'fund_account_id' => $fundAccountId,
                'amount' => $amount * 100, // in paise
                'currency' => 'INR',
                'mode' => 'IMPS',
                'purpose' => 'payout',
                'queue_if_low_balance' => true,
                'reference_id' => $reference,
                'narration' => 'Service Payment'
            ]);

        return $response->json();
    }
}
