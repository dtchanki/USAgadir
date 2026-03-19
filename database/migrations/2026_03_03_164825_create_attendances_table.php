<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            // Lien vers le membre
            $table->foreignId('member_id')->constrained()->onDelete('cascade');
            // Lien vers l'événement (pour que le calendrier devienne vert)
            $table->foreignId('event_id')->nullable()->constrained()->onDelete('cascade');
            // La date de présence
            $table->date('date');
            $table->timestamps();

            // Index unique pour éviter les doublons (1 membre = 1 présence par événement)
            $table->unique(['member_id', 'event_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
