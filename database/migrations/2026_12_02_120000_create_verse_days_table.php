<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('verse_days', function (Blueprint $table) {
            $table->id();
            $table->string('verse_ref');
            $table->date('shown_on')->nullable();
            $table->string('translation');
            $table->boolean('carried')->default(false);
            $table->string('audience');
            $table->text('gloss')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verse_days');
    }
};
