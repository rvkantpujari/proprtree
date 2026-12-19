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
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('property_name');
            $table->string('property_display_name');
            $table->string('property_slug');
            $table->string('random_slug_key')->unique();
            $table->integer('total_units');
            $table->string('street');
            $table->string('landmark')->nullable();
            $table->string('city');
            $table->string('state')->nullable();
            $table->foreignId('country_id')->constrained()
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
