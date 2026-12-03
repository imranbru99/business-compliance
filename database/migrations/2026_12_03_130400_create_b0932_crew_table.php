<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0932_crew', function (Blueprint $table) {
            $table->id();
            $table->string('crew_name');
            $table->string('role_title');
            $table->string('shift_name');
            $table->boolean('active_crew')->default(false);
            $table->string('station_name');
            $table->boolean('overtime_ok')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0932_crew');
    }
};
