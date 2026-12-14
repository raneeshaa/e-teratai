
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 40)->unique();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('ticket_session_id')
                ->constrained('ticket_sessions')
                ->restrictOnDelete();

            $table->string('buyer_name');
            $table->string('buyer_phone', 25);
            $table->string('buyer_email');
            $table->string('visitor_category', 50);
            $table->text('notes')->nullable();

            $table->unsignedInteger('quantity');
            $table->decimal('unit_price', 12, 2);
            $table->decimal('total_amount', 12, 2);

            // Kontrak integrasi dengan modul pembayaran Rara.
            $table->string('payment_status', 30)->default('pending');
            $table->string('payment_reference')->nullable();
            $table->timestamp('paid_at')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index(['payment_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_bookings');
    }
};