<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('deal_request_id');
            $table->unsignedBigInteger('offer_id');
            $table->unsignedBigInteger('buyer_id');
            $table->unsignedBigInteger('seller_id');

            $table->foreign('deal_request_id')->references('id')->on('deal_requests');
            $table->foreign('offer_id')->references('id')->on('offers');
            $table->foreign('buyer_id')->references('id')->on('users');
            $table->foreign('seller_id')->references('id')->on('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deals');
    }
};
