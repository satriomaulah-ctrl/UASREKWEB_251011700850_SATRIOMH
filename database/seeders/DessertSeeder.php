<?php

namespace Database\Seeders;

use App\Models\Dessert;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DessertSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['nutella-ferrero', 'Nutella Ferrero Cake', 'Chocolate Sponge, Nutella Ganache, Ferrero Rocher, Chocolate Shavings', 800000, 'Cake'],
            ['classic-birthday', 'Classic Birthday Cake', 'Vanilla Sponge, Vanilla Buttercream, Rainbow Sprinkles, Biscuit Crumb', 850000, 'Cake'],
            ['new-york-cheese', 'Classic New York Cheese Cake', 'Cream Cheese, Biscuit Base, Caramelised Nuts', 720000, 'Cheesecake'],
            ['chocolate-pudding', 'Chocolate Pudding with Vla', 'Dark Chocolate, Caramel Custard, Sponge, Vanilla Vla', 560000, 'Pudding'],
            ['red-velvet', 'Red Velvet Nougat Cake', 'Red Velvet Sponge, Cream Cheese, Nougat, Rum', 780000, 'Cake'],
        ];

        foreach ($items as [$file, $nama, $komposisi, $harga, $kategori]) {
            $path = "desserts/{$file}.jpg";
            Storage::disk('public')->put($path, file_get_contents(database_path("seeders/images/{$file}.jpg")));

            Dessert::updateOrCreate(
                ['nama_dessert' => $nama],
                ['gambar' => $path, 'komposisi' => $komposisi, 'harga' => $harga, 'kategori' => $kategori]
            );
        }
    }
}
