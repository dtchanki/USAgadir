<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('gdms', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('neighborhood')->nullable();
            // On définit le leader_id comme un simple nombre pour l'instant
            $table->unsignedBigInteger('leader_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('g_d_m_s');
    }
};
