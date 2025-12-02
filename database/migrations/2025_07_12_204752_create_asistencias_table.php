<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAsistenciasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('asistencias', function (Blueprint $table) {
            $table->id();
            $table->integer('id_asistencia'); //id que visualiza el cliente
            $table->foreignId('estudiante_id')->constrained('estudiantes')->onDelete('restrict');
            $table->foreignId('materia_id')->constrained('materias')->onDelete('restrict');
            $table->enum('estado', ['asistencia', 'retardo','inasistencia','justificado'])->default('asistencia');
            //$table->time('hora_entrada')->nullable();
            //$table->time('hora_salida')->nullable();
            $table->text('observaciones')->nullable();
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
        Schema::dropIfExists('asistencias');
    }
}
