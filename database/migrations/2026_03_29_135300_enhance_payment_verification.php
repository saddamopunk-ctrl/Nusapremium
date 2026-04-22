<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Expand the bookings status enum to include awaiting_confirmation and rejected
        if (config('database.default') === 'mysql') {
            DB::statement("ALTER TABLE bookings MODIFY COLUMN status ENUM('pending', 'awaiting_confirmation', 'confirmed', 'rejected', 'cancelled', 'expired') DEFAULT 'pending'");
        }

        // Expand the payments status enum to include awaiting_confirmation and rejected
        if (config('database.default') === 'mysql') {
            DB::statement("ALTER TABLE payments MODIFY COLUMN status ENUM('pending', 'awaiting_confirmation', 'paid', 'failed', 'rejected', 'refunded') DEFAULT 'pending'");
        }

        Schema::table('payments', function (Blueprint $table) {
            $table->text('admin_notes')->nullable()->after('gateway_response');
            $table->timestamp('rejected_at')->nullable()->after('paid_at');
            $table->unsignedBigInteger('verified_by')->nullable()->after('admin_notes');

            $table->foreign('verified_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['verified_by']);
            $table->dropColumn(['admin_notes', 'rejected_at', 'verified_by']);
        });

        DB::statement("ALTER TABLE payments MODIFY COLUMN status ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending'");
        DB::statement("ALTER TABLE bookings MODIFY COLUMN status ENUM('pending', 'confirmed', 'cancelled', 'expired') DEFAULT 'pending'");
    }
};
