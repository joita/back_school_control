<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFolioControlsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('folio_controls', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_tabla_referencia');
            $table->integer('ultimo_id_consecutivo');
            $table->text('descripcion');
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
        Schema::dropIfExists('folio_controls');
    }
}
