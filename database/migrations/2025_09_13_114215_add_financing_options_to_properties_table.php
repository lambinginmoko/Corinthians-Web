<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->decimal('total_contract_price', 15, 2)->nullable()->after('price');
            $table->decimal('reservation_fee', 15, 2)->nullable()->after('total_contract_price');
            $table->decimal('net_downpayment', 15, 2)->nullable()->after('reservation_fee');
            $table->json('downpayment_terms')->nullable()->after('net_downpayment');
            $table->decimal('loan_amount', 15, 2)->nullable()->after('downpayment_terms');
            $table->decimal('monthly_amortization', 15, 2)->nullable()->after('loan_amount');
            $table->decimal('required_income', 15, 2)->nullable()->after('monthly_amortization');
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn([
                'total_contract_price',
                'reservation_fee',
                'net_downpayment',
                'downpayment_terms',
                'loan_amount',
                'monthly_amortization',
                'required_income'
            ]);
        });
    }
};