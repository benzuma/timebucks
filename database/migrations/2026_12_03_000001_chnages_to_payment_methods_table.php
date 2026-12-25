<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const COLUMNS = ['currency', 'family', 'min_usd', 'max_usd', 'fee_usd', 'fee_pct', 'is_local'];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('payment_methods', function (Blueprint $table) {
            if (!Schema::hasColumn('payment_methods', 'currency')) {
                $table->string('currency', 8)->nullable()->after('name')->index();
            }
            if (!Schema::hasColumn('payment_methods', 'family')) {
                $table->string('family', 20)->nullable()->after('currency');
            }
            if (!Schema::hasColumn('payment_methods', 'min_usd')) {
                $table->decimal('min_usd', 12, 2)->nullable()->after('family');
            }
            if (!Schema::hasColumn('payment_methods', 'max_usd')) {
                $table->decimal('max_usd', 12, 2)->nullable()->after('min_usd');
            }
            if (!Schema::hasColumn('payment_methods', 'fee_usd')) {
                $table->decimal('fee_usd', 12, 2)->nullable()->after('max_usd');
            }
            if (!Schema::hasColumn('payment_methods', 'fee_pct')) {
                $table->decimal('fee_pct', 6, 4)->nullable()->after('fee_usd');
            }
            if (!Schema::hasColumn('payment_methods', 'is_local')) {
                $table->boolean('is_local')->default(false)->after('fee_pct');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_methods', function (Blueprint $table) {
            foreach (self::COLUMNS as $column) {
                if (Schema::hasColumn('payment_methods', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
