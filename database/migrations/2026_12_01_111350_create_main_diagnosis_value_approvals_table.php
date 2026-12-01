<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Several leaders agree on the organization values and the brand base
     * (08 · 8.6): which version each of them approved, per step.
     */
    public function up(): void
    {
        Schema::create('main_diagnosis_value_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('main_diagnosis_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('step', 32);
            $table->foreignId('version_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['main_diagnosis_id', 'user_id', 'step']);
            $table->index('user_id');
            $table->index('version_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('main_diagnosis_value_approvals');
    }
};
