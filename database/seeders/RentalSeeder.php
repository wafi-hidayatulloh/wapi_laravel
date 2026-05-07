<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rental; // Tambahkan baris ini

class RentalSeeder extends Seeder
{
    public function run(): void
    {
        // Bersihkan data lama agar tidak dobel
        Rental::truncate();

        // Pakai Model::create agar kolom timestamps diurus otomatis oleh Laravel
        Rental::create([
            'customer_name' => 'Andi',
            'ps_name' => 'PS5',
            'hours' => 2,
        ]);

        Rental::create([
            'customer_name' => 'Dava',
            'ps_name' => 'PS4',
            'hours' => 4,
        ]);

        Rental::create([
            'customer_name' => 'Doni',
            'ps_name' => 'PS2',
            'hours' => 2,
        ]);
    }
}