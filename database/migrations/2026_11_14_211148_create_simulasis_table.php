<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('simulasis', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('quantum');
            $table->json('proses');
            $table->json('hasil');
            $table->decimal('rata_tat', 8, 2);
            $table->decimal('rata_wt', 8, 2);
            $table->unsignedInteger('total_waktu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('simulasis');
    }
};