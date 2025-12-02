<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEvaluacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('evaluaciones', function (Blueprint $table) {
            $table->id();
            $table->integer('id_evaluacion'); //id que visualiza el cliente
            $table->foreignId('materia_id')->constrained('materias')->onDelete('restrict');
            $table->foreignId('docente_id')->constrained('docentes')->onDelete('restrict');
            $table->string('nombre', 120);
            $table->text('descripcion')->nullable();
            $table->enum('tipo', ['examen', 'tarea', 'proyecto', 'otro']); //entrega de tarea o proyecto
            $table->decimal('peso', 5, 2);
            $table->dateTime('fecha_apertura')->nullable();
            $table->dateTime('fecha_cierre')->nullable();
            $table->date('fecha_evaluacion')->nullable();
            $table->decimal('calificacion_maxima', 5, 2)->default(100);//puede ser que la maxima sea 80
            $table->decimal('calificacion_minima_aprobatoria', 5, 2)->default(60);
            $table->tinyInteger('orden')->unsigned()->nullable();
            $table->boolean('publicada')->default(false);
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
        Schema::dropIfExists('evaluaciones');
    }
}
