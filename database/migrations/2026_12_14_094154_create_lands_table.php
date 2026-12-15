<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('lands', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('zone');
            $table->text('description')->nullable();
            $table->unsignedInteger('area');
            $table->string('dimension')->nullable();
            $table->unsignedInteger('power_va')->nullable();
            $table->unsignedBigInteger('monthly_price');
            $table->unsignedTinyInteger('min_duration_months')->default(3);
            $table->enum('status', ['tersedia','disewa','pemeliharaan'])->default('tersedia');
            $table->date('available_at')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('lands'); }
};