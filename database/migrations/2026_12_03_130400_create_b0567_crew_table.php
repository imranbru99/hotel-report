<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0567_crew', function (Blueprint $table) {
            $table->id();
            $table->string('crew_name');
            $table->decimal('hourly_rate', 12, 2)->default(0);
            $table->unsignedInteger('hours_week')->default(0);
            $table->boolean('active_crew')->default(false);
            $table->string('station_name');
            $table->string('language_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0567_crew');
    }
};
