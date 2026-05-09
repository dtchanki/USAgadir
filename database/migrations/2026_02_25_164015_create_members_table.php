<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('phone')->nullable();
            $table->string('nationality')->nullable();

            // 2. Un membre appartient à un seul GDM
            $table->foreignId('gdm_id')
                ->nullable() // Indispensable pour ton seeder
                ->constrained('gdms')
                ->cascadeOnDelete();

            // 3. Un membre appartient à un seul Département
            $table->foreignId('department_id')->constrained('departments')->cascadeOnDelete();

            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
