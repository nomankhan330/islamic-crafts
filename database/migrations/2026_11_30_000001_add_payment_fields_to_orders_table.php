<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_method', 30)->default('cod')->after('discount_amount');
            $table->string('payment_status', 30)->default('unpaid')->after('payment_method');
            $table->string('transaction_id')->nullable()->after('payment_status');
            $table->text('payment_response')->nullable()->after('transaction_id');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['payment_method', 'payment_status', 'transaction_id', 'payment_response']);
        });
    }
};
