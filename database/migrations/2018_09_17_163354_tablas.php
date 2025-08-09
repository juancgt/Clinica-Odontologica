<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class Tablas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cliente',function (Blueprint $table){
            $table->increments('id');
            $table->string('nombre');
            $table->string('paterno')->nullable();
            $table->string('materno')->nullable();
            $table->string('ci')->nullable();
            $table->date('fecha_nacimiento')->nullable();
            $table->string('direccion')->nullable();
            $table->string('telefono')->nullable();
            $table->string('sexo')->nullable();
            $table->string('estado')->default("A");
            $table->integer('id_usuario')->unsigned();
            $table->timestamps();

            $table->foreign('id_usuario')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
        });

        /*Schema::create('medico',function (Blueprint $table){
            $table->increments('id');
            $table->string('nombre');
            $table->string('paterno')->nullable();
            $table->string('materno')->nullable();
            $table->string('ci')->nullable();
            $table->string('direccion')->nullable();
            $table->string('telefono')->nullable();
            $table->string('estado')->default("A");
            $table->integer('id_usuario')->unsigned();
            $table->timestamps();

            $table->foreign('id_usuario')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
        });*/

        Schema::create('especialidad',function (Blueprint $table){
            $table->increments('id');
            $table->string('nombre');
            //$table->integer('id_medico')->unsigned();
            $table->integer('id_usuario')->unsigned();
            $table->timestamps();

            /*$table->foreign('id_medico')->references('id')->on('medico')
                ->onUpdate('cascade')->onDelete('cascade');*/

            $table->foreign('id_usuario')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('turno',function (Blueprint $table){
            $table->increments('id');
            $table->string("turno");
            $table->integer("cantidad_clientes");
            $table->time('hora_inicial');
            $table->time('hora_final');
            $table->string('color');
            $table->string('estado')->default("A");
            $table->integer('id_usuario')->unsigned();
            $table->timestamps();

            $table->foreign('id_usuario')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
        });


        Schema::create('cita',function (Blueprint $table){
            $table->increments('id');
            $table->timestamp('fecha_inicial')->nullable();
            $table->timestamp("fecha_final")->nullable();
            $table->integer('id_cliente')->unsigned();
            $table->integer('id_usuario')->unsigned();
            $table->integer('id_turno')->unsigned();
            $table->string('estado')->default("P");
            $table->timestamps();

            $table->foreign('id_cliente')->references('id')->on('cliente')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_usuario')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_turno')->references('id')->on('turno')
                ->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('antecedentes',function (Blueprint $table){
            $table->increments('id');
            $table->date('fecha');
            $table->string('descripcion')->nullable();
            $table->integer('id_cliente')->unsigned();
            $table->integer('id_usuario')->unsigned();
            $table->timestamps();

            $table->foreign('id_usuario')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_cliente')->references('id')->on('cliente')
                ->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('patologia',function (Blueprint $table){
            $table->increments('id');
            $table->string('codigo');
            $table->string('nombre');
            $table->string('descripcion')->nullable();
            $table->string('estado')->default("A");
            $table->integer('id_usuario')->unsigned();
            $table->timestamps();

            $table->foreign('id_usuario')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
        });

        

        Schema::create('enfermedad',function (Blueprint $table){
            $table->increments('id');
            $table->integer('diente');
            $table->date('fecha');
            $table->string('estado')->default("A");
            $table->integer('id_patologia')->unsigned();
            $table->integer('id_cliente')->unsigned();
            $table->integer('id_usuario')->unsigned();
            $table->timestamps();

            $table->foreign('id_patologia')->references('id')->on('patologia')
                ->onUpdate('cascade')->onDelete('cascade');

            $table->foreign('id_cliente')->references('id')->on('cliente')
                ->onUpdate('cascade')->onDelete('cascade');

            $table->foreign('id_usuario')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('tratamiento',function (Blueprint $table){
            $table->increments('id');
            $table->string('diagnostico');
            $table->string('tratamiento')->nullable();
            $table->string('receta')->nullable();
            $table->decimal('precio',8,2)->default("0.00");
            $table->string('estado')->default("A");
            $table->integer('id_enfermedad')->unsigned();
            $table->integer('id_usuario')->unsigned();
            $table->timestamps();

            $table->foreign('id_enfermedad')->references('id')->on('enfermedad')
                ->onUpdate('cascade')->onDelete('cascade');

            $table->foreign('id_usuario')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('saldo',function (Blueprint $table){
            $table->increments('id');
            $table->decimal('monto',8,2)->default("0.00");
            $table->string('estado')->default("A");
            $table->integer('id_cliente')->unsigned();
            $table->integer('id_tratamiento')->unsigned();
            $table->integer('id_usuario')->unsigned();
            $table->timestamps();

            $table->foreign('id_cliente')->references('id')->on('cliente')
                ->onUpdate('cascade')->onDelete('cascade');
            
            $table->foreign('id_tratamiento')->references('id')->on('tratamiento')
                ->onUpdate('cascade')->onDelete('cascade');

            $table->foreign('id_usuario')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
