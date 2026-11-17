<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->string('shipment_number')->unique()->index();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('carrier_id')->constrained('carriers')->restrictOnDelete();
            $table->foreignId('origin_id')->constrained('locations')->restrictOnDelete();
            $table->foreignId('destination_id')->constrained('locations')->restrictOnDelete();
            $table->foreignId('current_location_id')->nullable()->constrained('locations')->nullOnDelete();

            $table->string('cargo_type')->default('General Cargo');
            $table->decimal('weight', 10, 2)->comment('in kg');
            $table->decimal('volume', 10, 2)->default(0)->comment('in m3');

            $table->dateTime('expected_departure');
            $table->dateTime('expected_arrival');
            $table->dateTime('actual_departure')->nullable();
            $table->dateTime('actual_arrival')->nullable();
            $table->dateTime('estimated_arrival')->nullable();

            $table->string('current_status', 30)->default('CREATED')->index();
            $table->string('delay_status', 20)->default('ON_TIME')->index(); // ON_TIME, DELAYED, EARLY
            $table->string('delay_severity', 20)->nullable(); // LOW, MEDIUM, HIGH
            $table->integer('delay_duration_minutes')->default(0);
            $table->text('delay_reason')->nullable();

            $table->decimal('current_latitude', 10, 7)->nullable();
            $table->decimal('current_longitude', 10, 7)->nullable();

            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['customer_id', 'current_status']);
            $table->index(['carrier_id', 'current_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
