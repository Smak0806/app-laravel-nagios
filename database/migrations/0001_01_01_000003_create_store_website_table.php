<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('store_website', function (Blueprint $table) {
            $table->smallInteger('website_id', false, true)->autoIncrement()->comment('Website ID');
            $table->string('code', 32)->nullable()->comment('Code');
            $table->string('name', 64)->nullable()->comment('Website Name');
            
            $table->primary('website_id');
            $table->unique('code', 'STORE_WEBSITE_CODE');
        });

        // Insertar los datos iniciales solo si la tabla está vacía
        if (DB::table('store_website')->count() == 0) {
            DB::table('store_website')->insert([
                ['website_id' => 0, 'code' => 'admin', 'name' => 'Admin'],
                ['website_id' => 1, 'code' => 'es', 'name' => 'Península y Baleares'],
                ['website_id' => 2, 'code' => 'pt', 'name' => 'Portugal'],
                ['website_id' => 3, 'code' => 'it', 'name' => 'Italia'],
                ['website_id' => 4, 'code' => 'fr', 'name' => 'Francia'],
                ['website_id' => 5, 'code' => 'ea', 'name' => 'Ceuta y Melilla'],
                ['website_id' => 6, 'code' => 'ic', 'name' => 'Islas Canarias'],
            ]);
        }
    }

    public function down()
    {
        Schema::dropIfExists('store_website');
    }
};