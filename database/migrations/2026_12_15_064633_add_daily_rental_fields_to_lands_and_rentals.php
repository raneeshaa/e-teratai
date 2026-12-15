
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lands', function (Blueprint $table) {
            $table->unsignedBigInteger('daily_price')
                ->default(0)
                ->after('monthly_price');

            $table->unsignedTinyInteger('min_duration_days')
                ->default(1)
                ->after('min_duration_months');
        });

        Schema::table('rentals', function (Blueprint $table) {
            $table->unsignedInteger('duration_days')
                ->default(1)
                ->after('duration_months');
        });
    }

    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->dropColumn('duration_days');
        });

        Schema::table('lands', function (Blueprint $table) {
            $table->dropColumn([
                'daily_price',
                'min_duration_days',
            ]);
        });
    }
};
