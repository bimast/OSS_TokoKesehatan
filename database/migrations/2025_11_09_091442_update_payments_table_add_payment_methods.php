<?php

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
        Schema::table('payments', function (Blueprint $table) {
            // Drop old method column
            $table->dropColumn('method');
        });

        Schema::table('payments', function (Blueprint $table) {
            // Add new payment method with more options
            $table->enum('payment_method', ['onsite', 'mbanking', 'paypal'])->default('onsite')->after('order_id');
            $table->string('bank_name')->nullable()->after('payment_method');
            $table->text('payment_proof')->nullable()->after('bank_name');
            $table->text('notes')->nullable()->after('payment_proof');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['payment_method', 'bank_name', 'payment_proof', 'notes']);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->enum('method', ['card', 'cod', 'paypal'])->default('cod');
        });
    }
};
