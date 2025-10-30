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
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('client_personal_name');
            $table->string('phone')->unique();
            $table->string('email')->unique();
            $table->string('gst_no')->unique();
            $table->integer('gst_applicable')->default(0);
            $table->string('pan_no')->unique();
            $table->enum('payment_terms', ['due on receipt', 'advance', '15 days credit', '30 days credit']);
            $table->integer('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
