<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Dates a facility is closed (public holidays, semester breaks, maintenance).
     * A one-day holiday has the same start and end date.
     */
    public function up(): void
    {
        Schema::create('facility_holidays', function (Blueprint $table) {
            $table->id();
            $table->foreignId('facility_id')->constrained()->cascadeOnDelete();
            $table->date('starts_on');
            $table->date('ends_on');
            $table->string('reason', 100)->nullable();
            $table->timestamps();

            $table->index(['facility_id', 'ends_on']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facility_holidays');
    }
};
