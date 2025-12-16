<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pkl_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pkl_application_id')->constrained('pkl_applications')->cascadeOnDelete();
            $table->string('assessor_name');
            $table->string('assessor_role')->default('guru_pembimbing');
            $table->unsignedTinyInteger('score'); // 0-100
            $table->text('notes')->nullable();
            $table->timestamp('assessed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pkl_assessments');
    }
};

