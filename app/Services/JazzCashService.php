<?php

namespace App\Services;

use App\Models\Order;
use App\Models\StoreSetting;

class JazzCashService
{
    public function isEnabled(): bool
    {
        return StoreSetting::getValue('jazzcash_enabled', '0') === '1';
    }

    public function isConfigured(): bool
    {
        return $this->getMerchantId() !== ''
            && $this->getPassword() !== ''
            && $this->getIntegritySalt() !== '';
    }

    public function getMode(): string
    {
        return StoreSetting::getValue('jazzcash_mode', 'sandbox') === 'live' ? 'live' : 'sandbox';
    }

    public function getMerchantId(): string
    {
        return (string) StoreSetting::getValue('jazzcash_merchant_id', env('JAZZCASH_MERCHANT_ID', ''));
    }

    public function getPassword(): string
    {
        return (string) StoreSetting::getValue('jazzcash_password', env('JAZZCASH_PASSWORD', ''));
    }

    public function getIntegritySalt(): string
    {
        return (string) StoreSetting::getValue('jazzcash_integrity_salt', env('JAZZCASH_INTEGRITY_SALT', ''));
    }

    public function getEndpoint(): string
    {
        if ($this->getMode() === 'live') {
            return 'https://payments.jazzcash.com.pk/CustomerPortal/transactionmanagement/merchantform/';
        }

        return 'https://sandbox.jazzcash.com.pk/CustomerPortal/transactionmanagement/merchantform/';
    }

    public function generateSecureHash(array $data): string
    {
        $filtered = [];
        foreach ($data as $key => $value) {
            if ($key === 'pp_SecureHash') {
                continue;
            }
            if ($value !== null && $value !== '') {
                $filtered[$key] = (string) $value;
            }
        }

        ksort($filtered);

        $salt = $this->getIntegritySalt();
        $hashString = $salt . '&' . implode('&', array_values($filtered));

        return strtoupper(hash_hmac('sha256', $hashString, $salt));
    }

    public function buildHostedCheckoutPayload(Order $order, string $returnUrl): array
    {
        $now = now()->timezone('Asia/Karachi');
        $txnDateTime = $now->format('YmdHis');
        $txnExpiry = $now->copy()->addHours(2)->format('YmdHis');
        $txnRefNo = 'T' . $txnDateTime . str_pad((string) $order->id, 4, '0', STR_PAD_LEFT);
        $amountInPaisa = (int) round(((float) $order->total_amount) * 100);

        $payload = [
            'pp_Version' => '1.1',
            'pp_TxnType' => '',
            'pp_Language' => 'EN',
            'pp_MerchantID' => $this->getMerchantId(),
            'pp_SubMerchantID' => '',
            'pp_Password' => $this->getPassword(),
            'pp_BankID' => '',
            'pp_ProductID' => '',
            'pp_TxnRefNo' => $txnRefNo,
            'pp_Amount' => (string) $amountInPaisa,
            'pp_TxnCurrency' => 'PKR',
            'pp_TxnDateTime' => $txnDateTime,
            'pp_BillReference' => preg_replace('/[^A-Za-z0-9]/', '', $order->order_number),
            'pp_Description' => 'Islamic Crafts Order ' . $order->order_number,
            'pp_TxnExpiryDateTime' => $txnExpiry,
            'pp_ReturnURL' => $returnUrl,
            'ppmpf_1' => (string) $order->id,
            'ppmpf_2' => '',
            'ppmpf_3' => '',
            'ppmpf_4' => '',
            'ppmpf_5' => '',
        ];

        $payload['pp_SecureHash'] = $this->generateSecureHash($payload);

        return $payload;
    }

    public function verifyCallback(array $payload): array
    {
        $receivedHash = strtoupper((string) ($payload['pp_SecureHash'] ?? ''));
        $responseCode = (string) ($payload['pp_ResponseCode'] ?? '');
        $responseMessage = (string) ($payload['pp_ResponseMessage'] ?? 'Payment could not be completed.');

        if ($receivedHash === '') {
            return [
                'valid' => false,
                'paid' => false,
                'message' => 'Missing security signature from JazzCash.',
            ];
        }

        $expectedHash = $this->generateSecureHash($payload);
        if (!hash_equals($expectedHash, $receivedHash)) {
            return [
                'valid' => false,
                'paid' => false,
                'message' => 'Security hash verification failed.',
            ];
        }

        return [
            'valid' => true,
            'paid' => $responseCode === '000',
            'code' => $responseCode,
            'message' => $responseMessage,
        ];
    }
}
