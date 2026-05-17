<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mountain_hiker_logs', function (Blueprint $table) {
            $table->foreignId('hiker_status_id')
                  ->nullable()
                  ->after('device_id')
                  ->constrained('mountain_hiker_status')
                  ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('mountain_hiker_logs', function (Blueprint $table) {
            $table->dropForeign(['hiker_status_id']);
            $table->dropColumn('hiker_status_id');
        });
    }
};