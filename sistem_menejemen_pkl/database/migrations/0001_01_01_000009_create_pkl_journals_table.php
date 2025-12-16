<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pkl_journals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pkl_application_id')->constrained('pkl_applications')->cascadeOnDelete();
            $table->date('log_date');
            $table->text('activity');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pkl_journals');
    }
};

