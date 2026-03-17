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
        Schema::create('payments', function (Blueprint $table) {
        $table->id();
        $table->string('order_id')->unique();   // Mã đơn hàng duy nhất
        $table->decimal('amount', 15, 2);       // Số tiền thanh toán
        $table->string('description')->nullable(); // Nội dung chuyển khoản
        $table->string('status')->default('pending'); // Trạng thái đơn hàng
        $table->timestamps(); // Thời gian tạo và cập nhật
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
