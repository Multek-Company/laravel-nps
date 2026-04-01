<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nps_dismissals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nps_survey_id')->constrained('nps_surveys')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->nullOnDelete();
            $table->timestamp('dismissed_at');
            $table->tinyInteger('attempt')->unsigned();
            $table->timestamp('created_at')->nullable();

            $table->index(['nps_survey_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nps_dismissals');
    }
};
