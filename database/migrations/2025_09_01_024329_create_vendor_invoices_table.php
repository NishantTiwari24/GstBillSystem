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
        Schema::create('vendor_invoices', function (Blueprint $table) {
            $table->id();
            $table->integer('party_id')->nullable();
            $table->date('invoice_date')->nullable();
            $table->string('invoice_number')->unique();
            $table->text('item_description')->nullable();
            $table->float('total_amount', 10)->default(0);
            $table->text('declaration')->nullable();
            $table->string('account_holder_name', 100)->nullable();
            $table->string('account_number', 20)->nullable();
            $table->string('bank_name', 100)->nullable();
            $table->string('ifsc_code', 20)->nullable();
            $table->text('branch_address')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendor_invoices');
    }
};
