<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('eid_plans', function (Blueprint $table) {
            $table->id();
            $table->string('plan_name');
            $table->string('eid_name');
            $table->date('prayer_on')->nullable();
            $table->string('masjid_name');
            $table->string('takbir_lead');
            $table->string('clothes');
            $table->boolean('meal_planned')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('eid_plans');
    }
};
