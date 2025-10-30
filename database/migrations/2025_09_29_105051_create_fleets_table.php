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
        Schema::create('fleets', function (Blueprint $table) {
            $table->id();
            $table->string('vehicle_no')->unique();
            $table->string('brand_no')->required();
            $table->integer('fleet_size')->required();
            $table->integer('fleet_capacity')->required();
            $table->string('type_of_fleet')->required();
            $table->string('type_of_carried_material')->rerquired();
            $table->enum('rto_permit', ['Local Permit (Gujarat Only)', 'National Permit']);
            $table->string('rto_permit_image')->nullable();
            $table->string('puc_no')->unique();
            $table->date('puc_expire_date')->nullable();
            $table->string('puc_image')->nullable();
            $table->string('insurence_no')->unique();
            $table->date('insurence_expire_date')->nullable();
            $table->string('insurence_image')->nullable();
            $table->string('fitness_expire_date')->nullable();
            $table->string('fitness_expire_image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fleet');
    }
};
