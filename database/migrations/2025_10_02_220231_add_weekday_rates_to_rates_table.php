<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rates', function (Blueprint $table) {
            $table->decimal('monday_rate', 8, 2)->nullable()->after('special_rate');
            $table->decimal('tuesday_rate', 8, 2)->nullable();
            $table->decimal('wednesday_rate', 8, 2)->nullable();
            $table->decimal('thursday_rate', 8, 2)->nullable();
            $table->decimal('friday_rate', 8, 2)->nullable();
            $table->decimal('saturday_rate', 8, 2)->nullable();
            $table->decimal('sunday_rate', 8, 2)->nullable();
        });

        // Fill defaults so nothing breaks
        DB::table('rates')->update([
            'monday_rate'    => 0.80,
            'tuesday_rate'   => 0.80,
            'wednesday_rate' => 0.80,
            'thursday_rate'  => 0.80,
            'friday_rate'    => 0.80,
            'saturday_rate'  => 0.90,
            'sunday_rate'    => 1.10,
        ]);

        // Remove old normal_rate if it exists
        Schema::table('rates', function (Blueprint $table) {
            if (Schema::hasColumn('rates', 'normal_rate')) {
                $table->dropColumn('normal_rate');
            }
        });
    }

    public function down(): void
    {
        Schema::table('rates', function (Blueprint $table) {
            $table->decimal('normal_rate', 8, 2)->nullable()->after('special_rate');
        });

        DB::table('rates')->update([
            'normal_rate' => 0.80,
        ]);

        Schema::table('rates', function (Blueprint $table) {
            $table->dropColumn([
                'monday_rate','tuesday_rate','wednesday_rate',
                'thursday_rate','friday_rate','saturday_rate','sunday_rate'
            ]);
        });
    }
};
