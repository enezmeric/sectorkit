<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ids of the people who offer this service. Empty means everybody.
        Schema::table('services', fn (Blueprint $table) => $table->json('team_ids')->nullable());
    }

    public function down(): void
    {
        Schema::table('services', fn (Blueprint $table) => $table->dropColumn('team_ids'));
    }
};
