<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('commandes', function (Blueprint $table) {
            $table->id();  // معرف تلقائي

            $table->date('date'); // تاريخ الطلب

            // روابط للجداول الأخرى
            $table->foreignId('projet_id')->constrained()->onDelete('cascade');
            $table->foreignId('plage_horaire_id')->constrained()->onDelete('cascade');
            $table->foreignId('mode_paiement_id')->constrained()->onDelete('cascade');
            $table->foreignId('programme_id')->constrained()->onDelete('cascade');
            $table->foreignId('produit_id')->constrained()->onDelete('cascade');

            $table->integer('quantite_liv')->nullable();   // كمية تم تسليمها
            $table->integer('quantite_com')->nullable();   // كمية الطلب

            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('commandes');
    }
};
