<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0327_record', function (Blueprint $table) {
            $table->id();
            $table->string('chart_no');
            $table->string('clinician_name');
            $table->decimal('fee_amount', 12, 2)->default(0);
            $table->string('priority_band');
            $table->string('channel_name');
            $table->decimal('balance_due', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0327_record');
    }
};
