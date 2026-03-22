<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('raison');
           $table->string('email');

           
            $table->string('password');
    $table->enum('role', ['admin', 'client'])->default('client');
$table->rememberToken();

          $table->string('adresse')->nullable();
            $table->string('tel');
            $table->string('fax')->nullable();
            $table->string('rc');
            $table->string('nif');
            $table->string('nis');
            $table->string('art');
            $table->boolean('bloque')->default(0);
            $table->boolean('valide')->default(1);

            $table->foreignId('wilaya_id')->constrained()->cascadeOnDelete();
            $table->foreignId('secteur_activite_id')->constrained()->cascadeOnDelete();
            
            $table->timestamps();

            // clients table
            


        });
    }



    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('clients');
    }
};
