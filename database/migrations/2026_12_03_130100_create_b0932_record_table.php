<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0932_record', function (Blueprint $table) {
            $table->id();
            $table->string('control_name');
            $table->string('rule_ref');
            $table->boolean('passed_check')->default(false);
            $table->string('job_title');
            $table->string('client_name');
            $table->decimal('balance_due', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0932_record');
    }
};
