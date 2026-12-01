<?php
namespace Database\Seeders;
use App\Models\{Product, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@kecils.test']);
        $admin->forceFill(['name' => 'Admin', 'password' => Hash::make('password'), 'is_admin' => true])->save();

        $samples = [
            ['Beanie Olive Bintang', 'Beanie rajut warna olive dengan motif bintang hitam. Hangat, elastis, pas untuk kepala dewasa.', 85000],
            ['Beanie Skull Abu', 'Beanie abu kebiruan dengan aplikasi tengkorak putih rajut.', 90000],
            ['Beanie Skull Hitam', 'Beanie hitam dengan aplikasi tengkorak abu muda.', 90000],
        ];
        foreach ($samples as [$name, $desc, $price]) {
            Product::firstOrCreate(['slug' => \Illuminate\Support\Str::slug($name)], [
                'name' => $name, 'description' => $desc, 'price' => $price,
                'stock' => 0, 'is_preorder' => true, 'is_active' => true,
            ]);
        }
    }
}
