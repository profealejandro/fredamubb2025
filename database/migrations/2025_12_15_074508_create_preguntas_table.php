<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('preguntas', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->id(); // unsignedBigInteger

            // FK a criterios (manual, no constrained)
            $table->unsignedBigInteger('criterio_id');

            // FK recursiva (se define después)
            $table->unsignedBigInteger('parent_id')->nullable();

            $table->enum('tipo', ['principal', 'subpregunta']);
            $table->text('enunciado');
            $table->json('opciones')->nullable();
            $table->integer('orden')->default(1);

            $table->timestamps();

            // FK a criterios (explícita)
            $table->foreign('criterio_id')
                  ->references('id')
                  ->on('criterios')
                  ->onDelete('cascade');
        });

        // FK recursiva en segundo paso (FORMA CORRECTA)
        Schema::table('preguntas', function (Blueprint $table) {
            $table->foreign('parent_id')
                  ->references('id')
                  ->on('preguntas')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('preguntas', function (Blueprint $table) {
            $table->dropForeign(['parent_id']);
            $table->dropForeign(['criterio_id']);
        });

        Schema::dropIfExists('preguntas');
    }
};
