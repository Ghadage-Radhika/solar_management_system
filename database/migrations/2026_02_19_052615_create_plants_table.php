<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plants', function (Blueprint $table) {
            $table->id();
            $table->string('plant_name');
            $table->string('location');
            $table->integer('capacity');
            $table->date('installation_date'); // required
            $table->float('energy_daily'); // required
            $table->float('energy_monthly'); // required
            $table->enum('maintenance_status', ['active','under maintenance','offline']); // required
            $table->text('description')->nullable();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plants');
    }
};
