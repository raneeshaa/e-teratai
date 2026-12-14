
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('e_tickets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ticket_booking_id')
                ->unique()
                ->constrained('ticket_bookings')
                ->cascadeOnDelete();

            $table->string('ticket_code', 40)->unique();
            $table->uuid('qr_token')->unique();
            $table->string('status', 20)->default('active');
            $table->timestamp('used_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('e_tickets');
    }
};