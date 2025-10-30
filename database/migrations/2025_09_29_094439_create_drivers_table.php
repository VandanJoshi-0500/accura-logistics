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
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->string('driver_name');
            $table->string('phone_no')->unique();
            $table->string('mobile_no')->unique();
            $table->string('driving_licence_image')->nullable();
            $table->date('dl_expire_date')->nullable();
            $table->string('aadhar_no', 12)->unique()->required();
            $table->string('aadhar_image')->nullable();
            $table->string('salary_per_month')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('bank_account_number')->nullable();
            $table->string('ifsc_code', 11)->nullable();
            $table->string('account_holder_name')->nullable();
            $table->string('branch')->nullable();
            $table->integer('driver_type')->default(0);
            $table->string('driver_refrence_name')->nullable();
            $table->string('driver_refrence_number')->nullable();
            $table->integer('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
