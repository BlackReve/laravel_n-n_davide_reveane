<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Tabella pivot per la relazione Many-to-Many tra articoli e tag.
     * Il nome segue la convenzione di Laravel: i due modelli al singolare, in ordine alfabetico (article_tag).
     * Se un articolo o un tag viene eliminato, le righe collegate nella pivot vengono eliminate in automatico (CASCADE).
     */
    public function up(): void
    {
        Schema::create('article_tag', function (Blueprint $table) {
            $table->id();
            $table->foreignId('article_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('article_tag');
    }
};
