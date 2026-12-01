<?php

namespace Database\Seeders;

use App\Models\Coupon;
use App\Models\StoreSetting;
use Illuminate\Database\Seeder;

class CouponsAndSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $coupons = [
            [
                'code' => 'CRAFTY10',
                'type' => 'percent',
                'value' => 10,
                'min_order_amount' => 0,
                'max_uses' => null,
                'is_active' => true,
            ],
            [
                'code' => 'EID200',
                'type' => 'fixed',
                'value' => 200,
                'min_order_amount' => 2000,
                'max_uses' => 100,
                'is_active' => true,
            ],
        ];

        foreach ($coupons as $c) {
            Coupon::firstOrCreate(['code' => $c['code']], $c);
        }

        $defaults = [
            'whatsapp_number' => env('WHATSAPP_NUMBER', '923001234567'),
            'instagram_url' => 'https://instagram.com',
            'instagram_handle' => '@islamiccrafts',
            'contact_email' => 'salam@islamiccrafts.com',
            'free_delivery_threshold' => '2500',
            'delivery_fee' => '250',
            'studio_hours' => 'Mon – Sat, 10 AM – 9 PM PKT',
            'announcement_text' => '✨ Free Nationwide Delivery on orders over Rs. 2,500 • Use code CRAFTY10 for 10% OFF!',
            'jazzcash_enabled' => '0',
            'jazzcash_mode' => 'sandbox',
            'jazzcash_merchant_id' => env('JAZZCASH_MERCHANT_ID', ''),
            'jazzcash_password' => env('JAZZCASH_PASSWORD', ''),
            'jazzcash_integrity_salt' => env('JAZZCASH_INTEGRITY_SALT', ''),
            'easypaisa_enabled' => '0',
            'easypaisa_mode' => 'sandbox',
            'easypaisa_store_id' => env('EASYPAISA_STORE_ID', ''),
            'easypaisa_hash_key' => env('EASYPAISA_HASH_KEY', ''),
        ];

        foreach ($defaults as $key => $val) {
            StoreSetting::firstOrCreate(['key' => $key], ['value' => $val]);
        }
    }
}
