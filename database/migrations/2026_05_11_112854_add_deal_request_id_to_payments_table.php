<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::table('payments', function (Blueprint $table) {
        $table->unsignedBigInteger('deal_request_id')->nullable()->after('id');
        $table->foreign('deal_request_id')->references('id')->on('deal_requests')->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::table('payments', function (Blueprint $table) {
        $table->dropForeign(['deal_request_id']);
        $table->dropColumn('deal_request_id');
    });
}};