<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('deal_request_id');
            $table->unsignedBigInteger('user_id');
            $table->double('price');
            $table->string('description', 2000);
            $table->integer('delivery_days');
            $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending');

            $table->foreign('deal_request_id')->references('id')->on('deal_requests')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
