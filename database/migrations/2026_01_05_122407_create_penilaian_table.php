<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('penilaians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alternative_id')->constrained()->cascadeOnDelete();
            $table->foreignId('variabel_id')->constrained('variabel')->cascadeOnDelete();
            $table->float('nilai');
            $table->timestamps();

            $table->unique(['alternative_id', 'variabel_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaian');
    }
};