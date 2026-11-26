<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->decimal('total_cost', 16, 2)->default(0)->after('volume')->comment('Total biaya ongkir pengiriman dalam IDR');
            $table->string('payment_status', 30)->default('UNPAID')->after('current_status')->index()->comment('UNPAID, PAID, WAITING_VERIFICATION');
            $table->string('payment_method', 50)->nullable()->after('payment_status')->comment('QRIS, VA_BCA, VA_MANDIRI, VA_BRI, CREDIT_CARD');
            $table->string('payment_reference', 100)->nullable()->after('payment_method')->comment('Nomor referensi / VA transaksi');
            $table->timestamp('paid_at')->nullable()->after('payment_reference');
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropColumn(['total_cost', 'payment_status', 'payment_method', 'payment_reference', 'paid_at']);
        });
    }
};
