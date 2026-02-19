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
            $table->text('admin_note')->nullable()->after('reason');
            $table->timestamp('viewed_at')->nullable()->after('admin_note');
            $table->timestamp('approved_at')->nullable()->after('viewed_at');
            $table->timestamp('rejected_at')->nullable()->after('approved_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['admin_note', 'viewed_at', 'approved_at', 'rejected_at']);
        });
    }
};
