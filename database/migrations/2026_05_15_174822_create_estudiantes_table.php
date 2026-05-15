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
        Schema::create('estudiantes', function (Blueprint $table) {
            $table->id(); // Tu campo id
            $table->string('nombres_completos', 100);
            $table->string('identificacion', 20)->unique();
            $table->string('curso', 50)->nullable();
            $table->integer('edad')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estudiantes');
    }
};
