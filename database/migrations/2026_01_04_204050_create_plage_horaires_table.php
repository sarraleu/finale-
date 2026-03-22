<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('plage_horaires', function (Blueprint $table) {
            $table->id();                  // معرف تلقائي
            $table->string('code')->unique();         // كود الفترة
            $table->string('description');  // وصف الفترة
            $table->timestamps();          // created_at & updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('plage_horaires');
    }
};
