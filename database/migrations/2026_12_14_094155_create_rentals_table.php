<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->string('registration_number')->unique();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('land_id')
                ->constrained('lands')
                ->cascadeOnDelete();

            $table->string('responsible_name');
            $table->string('nik');
            $table->string('business_name');
            $table->string('business_category');
            $table->string('phone');
            $table->string('email');

            $table->date('start_date');
            $table->unsignedInteger('duration_months');
            $table->decimal('estimated_total', 15, 2);

            $table->text('plan_description')->nullable();

            $table->enum('status', [
                'draft',
                'menunggu_verifikasi',
                'perlu_perbaikan',
                'disetujui',
                'ditolak',
            ])->default('draft');

            $table->text('manager_note')->nullable();
            $table->timestamp('submitted_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};