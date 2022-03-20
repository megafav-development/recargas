<?php

namespace Database\Seeders;

use App\Models\ReceiptType;
use Illuminate\Database\Seeder;

class ReceiptTypeSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        ReceiptType::insert([
            [
                'name' => 'bank-transfer',
                'label' => 'Transferencia bancaria'
            ],
            [
                'name' => 'bank-deposit',
                'label' => 'Deposito bancario'
            ],
            [
                'name' => 'giro',
                'label' => 'Giro'
            ],
            [
                'name' => 'cash',
                'label' => 'Efectivo'
            ]
        ]);
    }
}
