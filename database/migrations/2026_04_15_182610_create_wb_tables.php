<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWbTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $tables = ['sales', 'orders', 'stocks', 'incomes'];
        foreach ($tables as $name) {
            Schema::create($name, function (Blueprint $table) {
            $table->id();
            $table->string('external_id')->unique()->nullable();
            $table->json('data');
            $table->timestamps();
        }); 
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sales');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('stocks');
        Schema::dropIfExists('incomes');
    }
}
