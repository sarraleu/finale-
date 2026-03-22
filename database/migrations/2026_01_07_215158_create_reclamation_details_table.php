<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('reclamation_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('reclamation_id')
                  ->constrained('reclamations')
                  ->onDelete('restrict');  // ✅ إصلاح: حذف التفصيل لا

            $table->enum('sender_type', ['client', 'admin']);

            $table->enum('type', [
                'qualite',
                'quantite',
                'retard',
                'autre'
            ]);

            $table->text('message');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('reclamation_details');
    }
};

