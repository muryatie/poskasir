<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Supplier;

class InitialDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = ['Makanan', 'Minuman', 'Kebutuhan Pokok', 'Elektronik', 'Pakaian'];
        foreach ($categories as $cat) {
            Category::firstOrCreate(['name' => $cat]);
        }

        $suppliers = [
            ['name' => 'PT. Indofood', 'phone' => '08123456789', 'address' => 'Jakarta'],
            ['name' => 'PT. Wings', 'phone' => '08987654321', 'address' => 'Surabaya'],
            ['name' => 'Gudang Garam', 'phone' => '0822334455', 'address' => 'Kediri'],
        ];

        foreach ($suppliers as $sup) {
            Supplier::firstOrCreate(['name' => $sup['name']], $sup);
        }
    }
}
