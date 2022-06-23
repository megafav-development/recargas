<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('currencies', function (Blueprint $table) {
            $table->string('code');
            $table->string('name');
            $table->string('symbol');
            $table->primary('code');
        });

        DB::table('currencies')->insert([
            [
                'name' => 'Dólar estadounidense',
                'code' => 'USD',
                'symbol' => '$'
            ],
            [
                'name' => 'Dólar de Singapur',
                'code' => 'SGD',
                'symbol' => 'S$'
            ],
            [
                'name' => 'Euro',
                'code' => 'EUR',
                'symbol' => '€'
            ],
            [
                'name' => 'Rublo ruso',
                'code' => 'RUB',
                'symbol' => '₽'
            ],
            [
                'name' => 'Peso colombiano',
                'code' => 'COP',
                'symbol' => '$'
            ],
            [
                'name' => 'Real brasileño',
                'code' => 'BRL',
                'symbol' => 'R$'
            ],
            [
                'name' => 'Guaraní',
                'code' => 'PYG',
                'symbol' => '₲'
            ],
            [
                'name' => 'Peso mexicano',
                'code' => 'MXN',
                'symbol' => '$'
            ],
            [
                'name' => 'Ringgit malayo',
                'code' => 'MYR',
                'symbol' => 'RM'
            ],
            [
                'name' => 'Boliviano',
                'code' => 'BOB',
                'symbol' => 'Bs'
            ],
            [
                'name' => 'Peso argentino',
                'code' => 'ARS',
                'symbol' => '$'
            ],
            [
                'name' => 'Baht',
                'code' => 'THB',
                'symbol' => '฿'
            ],
            [
                'name' => 'Rupia india',
                'code' => 'INR',
                'symbol' => '₹'
            ],
            [
                'name' => 'Nuevo dólar taiwanés',
                'code' => 'TWD',
                'symbol' => 'NT$'
            ]
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('currencies');
    }
};
