<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMateriasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('materias', function (Blueprint $table) {
            $table->id();
            $table->integer('id_materia'); //id que visualiza el cliente
            $table->string('clave');
            $table->string('nombre');
            $table->text('descripcion');
            $table->enum('tipo', ['materia', 'curso']);
            $table->integer('creditos'); 
            $table->unsignedTinyInteger('semestre');
            $table->foreignId('plan_estudios_id')->constrained('plan_estudios');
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
        Schema::dropIfExists('materias');
    }
}
