<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', fn (Blueprint $table) => $table->json('category')->nullable());
        Schema::table('team_members', fn (Blueprint $table) => $table->unsignedSmallInteger('seats')->nullable());
        Schema::table('appointments', fn (Blueprint $table) => $table->unsignedSmallInteger('guests')->nullable());
    }

    public function down(): void
    {
        Schema::table('services', fn (Blueprint $table) => $table->dropColumn('category'));
        Schema::table('team_members', fn (Blueprint $table) => $table->dropColumn('seats'));
        Schema::table('appointments', fn (Blueprint $table) => $table->dropColumn('guests'));
    }
};
