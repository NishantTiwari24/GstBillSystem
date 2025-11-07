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
        Schema::create('parties', function (Blueprint $table) {
            $table->id();
            $table->enum("party_type", ['Vendor', 'Client', 'Supplier'])->nullable();
            $table->string('Full_name', 110)->nullable();
            $table->string('Phone_no',20)->nullable();
            $table->text('Address')->nullable();
            $table->string('email')->unique();
            $table->string('account_holder_name', 100)->nullable();
            $table->string('account_number', 20)->unique();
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
        Schema::dropIfExists('parties');
    }
};
