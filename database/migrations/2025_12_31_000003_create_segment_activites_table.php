<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('segment_activites', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('description')->unique(); // أو 'name'
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('segment_activites');
    }
};
