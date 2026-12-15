<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('e_tickets', function (Blueprint $table) {
            // Lepaskan foreign key terlebih dahulu
            $table->dropForeign(['ticket_booking_id']);

            // Hapus unique constraint
            $table->dropUnique(['ticket_booking_id']);

            // Tambahkan index biasa agar foreign key tetap didukung
            $table->index('ticket_booking_id');

            // Pasang kembali foreign key
            $table->foreign('ticket_booking_id')
                ->references('id')
                ->on('ticket_bookings')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('e_tickets', function (Blueprint $table) {
            $table->dropForeign(['ticket_booking_id']);
            $table->dropIndex(['ticket_booking_id']);

            $table->unique('ticket_booking_id');

            $table->foreign('ticket_booking_id')
                ->references('id')
                ->on('ticket_bookings')
                ->cascadeOnDelete();
        });
    }
};