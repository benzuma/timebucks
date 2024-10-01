<?php

use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->decimal('amount', 20, 5)->nullable();
            $table->integer('type')->nullable();
            $table->foreignIdFor(PaymentMethod::class)->nullable();
            $table->integer('status')->nullable();
            $table->foreignIdFor(User::class)->nullable();
            $table->string('code')->nullable();
            $table->string('address')->nullable();
            $table->string('method')->nullable();
            $table->string('pay_address')->nullable();
            $table->string('invoice_url')->nullable();
            $table->dateTime('approved_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
