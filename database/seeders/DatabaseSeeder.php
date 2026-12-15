<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'Canteen Admin',
                'email' => 'admin@canteen.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Test Student',
                'email' => 'student@test.com',
                'password' => Hash::make('student123'),
                'role' => 'user',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $foods = [
            ['Chicken Biryani',  'Fragrant basmati rice cooked with tender chicken and spices.', 150.00, 'biryani.svg',     'Available'],
            ['Beef Khichuri',    'Hot rice and lentil khichuri served with spicy beef curry.',   130.00, 'khichuri.svg',    'Available'],
            ['Chicken Burger',   'Crispy chicken patty with lettuce, cheese and special sauce.', 120.00, 'burger.svg',      'Available'],
            ['Club Sandwich',    'Toasted bread with chicken, egg, tomato and cucumber.',         90.00, 'sandwich.svg',    'Available'],
            ['French Fries',     'Golden crispy potato fries with ketchup.',                      70.00, 'fries.svg',       'Available'],
            ['Samosa (2 pcs)',   'Crunchy samosa filled with spiced potato and peas.',            20.00, 'samosa.svg',      'Available'],
            ['Egg Fried Rice',   'Wok-fried rice with egg, carrot and green peas.',              110.00, 'fried_rice.svg',  'Available'],
            ['Chicken Fry',      'Two pieces of crispy fried chicken.',                          100.00, 'chicken_fry.svg', 'Available'],
            ['Egg Noodles',      'Stir-fried noodles with egg and fresh vegetables.',             80.00, 'noodles.svg',     'Available'],
            ['Milk Tea',         'Hot tea with milk, perfect for a study break.',                 15.00, 'tea.svg',         'Available'],
            ['Cold Coffee',      'Chilled coffee blended with milk and ice.',                     80.00, 'coffee.svg',      'Available'],
            ['Orange Juice',     'Fresh orange juice (currently out of stock).',                  60.00, 'juice.svg',       'Unavailable'],
        ];

        foreach ($foods as [$name, $desc, $price, $image, $avail]) {
            DB::table('foods')->insert([
                'food_name' => $name,
                'description' => $desc,
                'price' => $price,
                'image' => $image,
                'availability' => $avail,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
