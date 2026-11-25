<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->string('transport_mode', 10)->default('SEA')->after('cargo_type')->comment('SEA (Jalur Laut) or AIR (Jalur Udara)');
            $table->string('weather_safety_status', 30)->default('CLEAR_TO_PROCEED')->after('delay_reason')->comment('CLEAR_TO_PROCEED or WEATHER_HOLD');
            $table->text('weather_note')->nullable()->after('weather_safety_status');
        });

        Schema::table('carriers', function (Blueprint $table) {
            $table->string('transport_mode', 10)->default('SEA')->after('code')->comment('SEA or AIR');
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropColumn(['transport_mode', 'weather_safety_status', 'weather_note']);
        });

        Schema::table('carriers', function (Blueprint $table) {
            $table->dropColumn('transport_mode');
        });
    }
};
