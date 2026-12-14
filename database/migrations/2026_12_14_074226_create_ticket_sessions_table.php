
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_sessions', function (Blueprint $table) {
            $table->id();
            $table->date('visit_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedInteger('quota');
            $table->unsignedInteger('booked_quota')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['visit_date', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_sessions');
    }
};