<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // What the quote form asks. The owner edits it in the panel.
        Schema::create('quote_questions', function (Blueprint $table) {
            $table->id();
            $table->json('question');
            $table->json('hint')->nullable();
            $table->string('kind', 20)->default('text');
            $table->json('choices')->nullable();
            $table->boolean('is_required')->default(false);
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status', 20)->default('new')->index();
            // Questions and answers as they were that day, so a changed form does not change old requests.
            $table->json('answers')->nullable();
            $table->string('name');
            $table->string('phone', 40);
            $table->string('email')->nullable();
            $table->text('note')->nullable();
            $table->string('price', 60)->nullable();
            $table->text('message')->nullable();
            $table->dateTime('offered_at')->nullable();
            $table->string('locale', 5);
            $table->dateTime('consented_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quotes');
        Schema::dropIfExists('quote_questions');
    }
};
