<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('deal_request_id')->constrained('deal_requests')->onDelete('cascade');
            $table->foreignId('offer_id')->constrained('offers')->onDelete('cascade');
            $table->foreignId('buyer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('seller_id')->constrained('users')->onDelete('cascade');
            $table->enum('status', ['pending', 'confirmed', 'delivered', 'cancelled'])->default('pending');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['deal_request_id']);
            $table->dropForeign(['offer_id']);
            $table->dropForeign(['buyer_id']);
            $table->dropForeign(['seller_id']);
            $table->dropColumn(['deal_request_id', 'offer_id', 'buyer_id', 'seller_id', 'status']);
        });
    }
};