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
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->string('comapany_name');
            $table->string('contact_person_name')->nullable();
            $table->string('phone_no')->nullable();
            $table->string('mobile_no')->nullable();
            $table->string('email')->unique()->nullable();
            $table->string('address')->required();
            $table->enum('payment_terms', ['due on receipt', 'advance', '15 days credit', '30 days credit']);
            $table->string('gst_no')->unique();
            $table->integer('add_fleet')->default(0);
            $table->string('vehicle_type')->nullable();
            $table->string('pan_no')->unique();
            $table->string('tds_applicable')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};
