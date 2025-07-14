<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCalificacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('calificaciones', function (Blueprint $table) {
            $table->id();
            $table->integer('id_calificacion'); //id que visualiza el cliente
            $table->foreignId('estudiante_id')->constrained('estudiantes')->onDelete('restrict');
            $table->foreignId('materia_id')->constrained('materias')->onDelete('restrict');
            //$table->foreignId('periodo_id')->constrained('periodos')->onDelete('restrict');
            $table->decimal('calificacion', 5, 2);
            $table->text('observaciones')->nullable();
            $table->date('fecha')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreignId('empresa_id')->constrained('empresas');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('calificaciones');
    }
}
