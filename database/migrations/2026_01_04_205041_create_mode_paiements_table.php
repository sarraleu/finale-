<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('mode_paiements', function (Blueprint $table) {
            $table->id();                 // معرف تلقائي
            $table->string('code')->unique();      // كود طريقة الدفع
            $table->string('description'); // وصف طريقة الدفع
            $table->timestamps();         // created_at & updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('mode_paiements');
    }
};

