<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@absfood.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Create Rider User
        User::create([
            'name' => 'Rider User',
            'email' => 'rider@absfood.com',
            'password' => Hash::make('rider123'),
            'role' => 'rider',
        ]);

        // Create Menu Items
        $menuItems = [
            ['name' => 'Margherita Pizza', 'cuisine' => 'italian', 'price' => 2200, 'desc' => 'Classic tomato, mozzarella & basil on a thin crust.', 'img' => 'https://www.tasteofhome.com/wp-content/uploads/2024/03/Margherita-Pizza-_EXPS_TOHVP24_275515_MF_02_28_1.jpg'],
            ['name' => 'Spaghetti Carbonara', 'cuisine' => 'italian', 'price' => 1850, 'desc' => 'Creamy egg sauce, pancetta and parmesan.', 'img' => 'https://static01.nyt.com/images/2021/02/14/dining/carbonara-horizontal/carbonara-horizontal-mediumSquareAt3X-v2.jpg'],
            ['name' => 'Kung Pao Chicken', 'cuisine' => 'chinese', 'price' => 1099, 'desc' => 'Stir-fried chicken, peanuts, chilies and veggies.', 'img' => 'https://images.unsplash.com/photo-1559305616-3f99cd43e353?q=80&w=900&auto=format&fit=crop'],
            ['name' => 'Chow Mein', 'cuisine' => 'chinese', 'price' => 1080, 'desc' => 'Wok-tossed noodles with crisp vegetables.', 'img' => 'https://takestwoeggs.com/wp-content/uploads/2025/05/Cantonese-Chow-Mein-noodle-pull.jpg'],
            ['name' => 'Tacos al Pastor', 'cuisine' => 'mexican', 'price' => 1890, 'desc' => 'Pork, pineapple, cilantro and onions on soft tortillas.', 'img' => 'https://iamafoodblog.b-cdn.net/wp-content/uploads/2021/05/al-pastor-3507w.jpg'],
            ['name' => 'Chicken Biryani', 'cuisine' => 'indian', 'price' => 589, 'desc' => 'Long-grain rice with spices and marinated chicken.', 'img' => 'https://ministryofcurry.com/wp-content/uploads/2024/06/chicken-biryani-5.jpg'],
            ['name' => 'Paneer Butter Masala', 'cuisine' => 'indian', 'price' => 899, 'desc' => 'Paneer in rich tomato-butter gravy.', 'img' => 'https://www.mygingergarlickitchen.com/wp-content/rich-markup-images/1x1/1x1-restaurant-style-paneer-butter-masala-paneer-makhani-video-recipe.jpg'],
            ['name' => 'Cheeseburger', 'cuisine' => 'american', 'price' => 1095, 'desc' => 'Grilled beef patty, cheese, pickles and sauce.', 'img' => 'https://images.unsplash.com/photo-1550547660-d9450f859349?q=80&w=900&auto=format&fit=crop'],
            ['name' => 'BBQ Ribs', 'cuisine' => 'american', 'price' => 1119, 'desc' => 'Slow-cooked ribs with smoky glaze.', 'img' => 'https://images.unsplash.com/photo-1544025162-d76694265947?q=80&w=900&auto=format&fit=crop'],
            ['name' => 'Falafel Wrap', 'cuisine' => 'mediterranean', 'price' => 1099, 'desc' => 'Crispy falafel, tahini, salad in warm flatbread.', 'img' => 'https://static.toiimg.com/photo/62708678.cms'],
            ['name' => 'Pad Thai', 'cuisine' => 'thai', 'price' => 1099, 'desc' => 'Rice noodles, tamarind, egg, sprouts & peanuts.', 'img' => 'https://inquiringchef.com/wp-content/uploads/2023/02/Authentic-Pad-Thai_square-1908.jpg'],
            ['name' => 'Chicken Caesar Salad', 'cuisine' => 'american', 'price' => 1350, 'desc' => 'Grilled chicken, romaine, parmesan & croutons.', 'img' => 'https://healthyfitnessmeals.com/wp-content/uploads/2020/05/instagram-In-Stream_Square___Low-carb-Caesar-salad-4.jpg'],
        ];

        foreach ($menuItems as $item) {
            MenuItem::create([
                'name' => $item['name'],
                'description' => $item['desc'],
                'price' => $item['price'],
                'cuisine' => $item['cuisine'],
                'image_url' => $item['img'],
                'is_available' => true,
            ]);
        }
    }
}
