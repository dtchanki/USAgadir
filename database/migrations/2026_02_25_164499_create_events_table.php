<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();

            $table->uuid('series_id')->nullable()->index();
            $table->date('series_start_date')->nullable();
            $table->date('series_end_date')->nullable();

            $table->string('title');
            $table->string('type')->default('Service');

            $table->dateTime('starts_at');
            $table->dateTime('ends_at')->nullable();

            $table->string('location')->nullable();

            $table->string('event_mode')->nullable()->index(); // single | multi_day | sunday_service | recurring
            $table->unsignedTinyInteger('service_order')->nullable(); // 1,2,3 for Sunday Service

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->boolean('attendance_done')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
