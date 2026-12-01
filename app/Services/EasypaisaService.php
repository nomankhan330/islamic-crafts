<?php

namespace App\Services;

use App\Models\Order;
use App\Models\StoreSetting;

class EasypaisaService
{
    public function isEnabled(): bool
    {
        return StoreSetting::getValue('easypaisa_enabled', '0') === '1';
    }

    public function isConfigured(): bool
    {
        return $this->getStoreId() !== '' && $this->getHashKey() !== '';
    }

    public function getMode(): string
    {
        return StoreSetting::getValue('easypaisa_mode', 'sandbox') === 'live' ? 'live' : 'sandbox';
    }

    public function getStoreId(): string
    {
        return (string) StoreSetting::getValue('easypaisa_store_id', env('EASYPAISA_STORE_ID', ''));
    }

    public function getHashKey(): string
    {
        return (string) StoreSetting::getValue('easypaisa_hash_key', env('EASYPAISA_HASH_KEY', ''));
    }

    public function getEndpoint(): string
    {
        if ($this->getMode() === 'live') {
            return 'https://easypay.easypaisa.com.pk/easypay/Index.jsf';
        }

        return 'https://easypaystg.easypaisa.com.pk/easypay/Index.jsf';
    }

    public function getConfirmEndpoint(): string
    {
        if ($this->getMode() === 'live') {
            return 'https://easypay.easypaisa.com.pk/easypay/Confirm.jsf';
        }

        return 'https://easypaystg.easypaisa.com.pk/easypay/Confirm.jsf';
    }

    /**
     * Generate AES-128-ECB encrypted merchantHashedReq per Easypay specification
     */
    public function generateMerchantHash(array $params): string
    {
        ksort($params);

        $pairs = [];
        foreach ($params as $key => $value) {
            if ($value !== null && $value !== '') {
                $pairs[] = "{$key}={$value}";
            }
        }
        $queryString = implode('&', $pairs);

        $hashKey = $this->getHashKey();
        $cipher = 'AES-128-ECB';
        $encrypted = openssl_encrypt($queryString, $cipher, $hashKey, OPENSSL_RAW_DATA);

        return $encrypted !== false ? base64_encode($encrypted) : '';
    }

    public function buildHostedCheckoutPayload(Order $order, string $postBackUrl): array
    {
        $now = now()->timezone('Asia/Karachi');
        $expiryDate = $now->copy()->addHours(2)->format('Ymd His');
        $orderRefNum = 'EP' . $now->format('YmdHis') . str_pad((string) $order->id, 4, '0', STR_PAD_LEFT);
        $amount = number_format((float) $order->total_amount, 2, '.', '');

        $cleanPhone = preg_replace('/[^0-9]/', '', (string) $order->customer_phone);
        if (str_starts_with($cleanPhone, '92')) {
            $cleanPhone = '0' . substr($cleanPhone, 2);
        }

        $hashParams = [
            'amount' => $amount,
            'autoRedirect' => '1',
            'emailAddr' => $order->customer_email ?: 'customer@islamiccrafts.com',
            'expiryDate' => $expiryDate,
            'mobileNum' => $cleanPhone,
            'orderRefNum' => $orderRefNum,
            'postBackURL' => $postBackUrl,
            'storeId' => $this->getStoreId(),
        ];

        $merchantHashedReq = $this->generateMerchantHash($hashParams);

        return [
            'storeId' => $this->getStoreId(),
            'amount' => $amount,
            'postBackURL' => $postBackUrl,
            'orderRefNum' => $orderRefNum,
            'expiryDate' => $expiryDate,
            'autoRedirect' => '1',
            'emailAddr' => $hashParams['emailAddr'],
            'mobileNum' => $cleanPhone,
            'merchantHashedReq' => $merchantHashedReq,
        ];
    }
}
