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
        Schema::create('utility_bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contract_id')->constrained('contracts')->onDelete('cascade');
            $table->foreignId('listing_id')->constrained('listings')->onDelete('cascade');
            $table->foreignId('landlord_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('tenant_id')->constrained('users')->onDelete('cascade');
            
            // Thông tin hóa đơn
            $table->string('bill_number')->unique()->comment('Số hóa đơn');
            $table->date('bill_date')->comment('Ngày lập hóa đơn');
            $table->date('due_date')->comment('Hạn thanh toán');
            $table->enum('status', ['pending', 'paid', 'overdue', 'cancelled'])->default('pending');
            
            // Tiền phòng
            $table->decimal('room_price', 15, 2)->default(0)->comment('Tiền phòng');
            
            // Điện
            $table->integer('electricity_old_reading')->nullable()->comment('Số điện cũ');
            $table->integer('electricity_new_reading')->nullable()->comment('Số điện mới');
            $table->integer('electricity_usage')->nullable()->comment('Số điện tiêu thụ (kWh)');
            $table->decimal('electricity_price_per_unit', 10, 2)->nullable()->comment('Giá điện/đơn vị');
            $table->decimal('electricity_total', 15, 2)->default(0)->comment('Tổng tiền điện');
            
            // Nước
            $table->integer('water_old_reading')->nullable()->comment('Số nước cũ');
            $table->integer('water_new_reading')->nullable()->comment('Số nước mới');
            $table->integer('water_usage')->nullable()->comment('Số nước tiêu thụ (m³)');
            $table->decimal('water_price_per_unit', 10, 2)->nullable()->comment('Giá nước/đơn vị');
            $table->decimal('water_total', 15, 2)->default(0)->comment('Tổng tiền nước');
            
            // Dịch vụ
            $table->decimal('wifi_price', 15, 2)->default(0)->comment('Tiền wifi');
            $table->decimal('garbage_price', 15, 2)->default(0)->comment('Tiền rác');
            
            // Tổng tiền
            $table->decimal('total_amount', 15, 2)->default(0)->comment('Tổng tiền');
            
            // Thanh toán
            $table->enum('payment_status', ['pending', 'paid', 'failed'])->default('pending');
            $table->timestamp('paid_at')->nullable();
            $table->text('notes')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('utility_bills');
    }
};
