<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('projets', function (Blueprint $table) {
            $table->id();

            $table->string('code')->unique();
            $table->string('intitule');

            $table->date('debut');
            $table->date('fin')->nullable();

            // وضع قيمة افتراضية 0 لتجنب Null
            $table->integer('quantite_exp')->default(0);
            $table->integer('quantite_accp')->default(0);
            $table->integer('quantite_liv')->default(0);
            $table->integer('quantite_p')->default(0);

            $table->boolean('bloque')->default(0);
            $table->boolean('valide')->default(1);

            // Foreign Keys
            $table->foreignId('client_id')
                  ->constrained('clients')
                  ->cascadeOnDelete();

            $table->foreignId('segment_activite_id')
                  ->constrained('segment_activites')
                  ->cascadeOnDelete();

            $table->foreignId('wilaya_id')
                   ->nullable() // حتى لا تؤثر على البيانات القديمة
                   ->constrained('wilayas')
                   ->nullOnDelete();

            $table->timestamps();
        });
    }
    public function down()
    {
        Schema::dropIfExists('projets');
    }
};

