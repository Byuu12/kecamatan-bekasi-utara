<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->string('counter_number', 50)->default('Loket 1')->after('category');
            $table->unsignedInteger('daily_quota')->default(30)->after('counter_number');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['counter_number', 'daily_quota']);
        });
    }
};