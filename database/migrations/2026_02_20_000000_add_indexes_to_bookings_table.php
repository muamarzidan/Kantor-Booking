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
        Schema::table('bookings', function (Blueprint $table) {
            $table->index(['asset_id', 'status', 'start_date', 'end_date'], 'idx_bookings_conflict_lookup');
            $table->index(['user_id', 'status'], 'idx_bookings_user_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropIndex('idx_bookings_conflict_lookup');
            $table->dropIndex('idx_bookings_user_status');
        });
    }
};
