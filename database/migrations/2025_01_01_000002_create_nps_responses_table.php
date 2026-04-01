<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nps_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nps_survey_id')->constrained('nps_surveys')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->nullOnDelete();
            $table->tinyInteger('score')->unsigned();
            $table->text('comment')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->unique(['nps_survey_id', 'user_id']);
            $table->index('score');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nps_responses');
    }
};
