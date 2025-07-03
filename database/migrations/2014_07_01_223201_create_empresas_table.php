<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmpresasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('empresas', function (Blueprint $table) {
            
            /*
            'id_empresa', 
        'nombre',
        'rfc',
        'razon_social',
        'created_by',
        'updated_by',
        'is_active'
            */
            $table->id();
            $table->integer('id_empresa'); //id que visualiza el cliente
            $table->string('nombre');
            $table->string('rfc')->unique();
            $table->string('razon_social')->unique();
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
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
        Schema::dropIfExists('empresas');
    }
}
