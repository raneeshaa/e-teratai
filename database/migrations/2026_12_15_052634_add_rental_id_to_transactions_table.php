<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->foreignId('rental_id')
                ->nullable()
                ->after('tenant_id')
                ->constrained('rentals')
                ->nullOnDelete();

            $table->unique('rental_id');
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['rental_id']);
            $table->dropUnique(['rental_id']);
            $table->dropColumn('rental_id');
        });
    }
};
