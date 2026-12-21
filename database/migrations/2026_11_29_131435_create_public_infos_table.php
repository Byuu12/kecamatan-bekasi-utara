<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('public_infos', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('icon', 40)->default('clipboard');
            $table->enum('theme', ['blue', 'amber', 'green'])->default('blue');
            $table->json('points');
            $table->unsignedInteger('sort_order')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('public_infos');
    }
};