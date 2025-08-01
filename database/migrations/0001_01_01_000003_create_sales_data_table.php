<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('sales_data', function (Blueprint $table) {
            $table->id();
            $table->integer('hora');
            $table->decimal('pedidos_minimos', 10, 2);
            $table->integer('store_id');
            $table->integer('app');
            $table->timestamps();
            
            $table->index(['store_id', 'app', 'hora']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('sales_data');
    }
};