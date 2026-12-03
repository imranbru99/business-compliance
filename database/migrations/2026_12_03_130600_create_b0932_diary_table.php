<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0932_diary', function (Blueprint $table) {
            $table->id();
            $table->string('entry_title');
            $table->date('happened_on')->nullable();
            $table->string('owner_name');
            $table->string('severity');
            $table->decimal('cost_impact', 12, 2)->default(0);
            $table->string('next_step');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0932_diary');
    }
};
