<?php

namespace App\Services;

use Smsapi\Client\Curl\SmsapiHttpClient;
use Smsapi\Client\Feature\Sms\Bag\SendSmsBag;

class SmsapiService
{
    protected $service;

    public function __construct()
    {
        $client = new SmsapiHttpClient();

        $this->service = $client->smsapiPlService(config('smsapi.token'));
    }

    public function send(string $phoneNumber, string $message): void
    {
        $sms = SendSmsBag::withMessage($phoneNumber, $message);

        $this->service->smsFeature()->sendSms($sms);
    }

    public function ping(): bool
    {
        $result = $this->service->pingFeature()->ping();

        return $result->authorized;
    }
}