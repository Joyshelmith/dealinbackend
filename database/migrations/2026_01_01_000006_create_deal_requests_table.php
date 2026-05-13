<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deal_requests', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('description', 2000);
            $table->double('budget');
            $table->date('deadline');
            $table->enum('status', ['open', 'closed', 'fulfilled'])->default('open');
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('user_id');

            $table->foreign('category_id')->references('id')->on('categories');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deal_requests');
    }
};
