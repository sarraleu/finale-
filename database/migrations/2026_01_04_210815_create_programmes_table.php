<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('programmes', function (Blueprint $table) {
            $table->id();                   // معرف تلقائي
            $table->string('du_au');        // فترة من – إلى
            $table->timestamps();           // created_at & updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('programmes');
    }
};

