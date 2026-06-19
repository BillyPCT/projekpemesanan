<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use App\Models\Review;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===== SEED MENU ITEMS =====
        $menus = [
            [
                'name'          => 'Biryani Ayam Original',
                'description'   => 'Ayam kampung pilihan, beras basmati, rempah Pakistan autentik, raita yogurt. Porsi besar, kenyang maksimal.',
                'price'         => 30000,
                'category'      => 'biryani',
                'image_url'     => 'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=400&q=80',
                'is_available'  => true,
                'is_popular'    => true,
                'is_spicy'      => true,
                'spicy_level'   => 'pedas',
                'coming_soon'   => false,
                'reviews_count' => 142,
                'rating'        => 5.0,
            ],
            [
                'name'          => 'Biryani Daging Sapi',
                'description'   => 'Daging sapi slow-cooked 3 jam dengan bumbu karahi khas Karachi. Tekstur empuk, kuah kental, rasa dalam.',
                'price'         => 40000,
                'category'      => 'biryani',
                'image_url'     => 'https://images.unsplash.com/photo-1599043513900-ed6fe01d3833?w=400&q=80',
                'is_available'  => true,
                'is_popular'    => false,
                'is_spicy'      => true,
                'spicy_level'   => 'extra_pedas',
                'coming_soon'   => false,
                'reviews_count' => 98,
                'rating'        => 5.0,
            ],
            [
                'name'          => 'Biryani Nampan Ayam',
                'description'   => 'Biryani ayam porsi nampan besar, cukup untuk 4–6 orang. Disajikan lengkap dengan raita, acar, dan kerupuk papadum.',
                'price'         => 125000,
                'category'      => 'biryani',
                'image_url'     => 'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=400&q=80',
                'is_available'  => true,
                'is_popular'    => true,
                'is_spicy'      => false,
                'spicy_level'   => null,
                'coming_soon'   => false,
                'reviews_count' => 74,
                'rating'        => 5.0,
            ],
            [
                'name'          => 'Biryani Nampan Daging Sapi',
                'description'   => 'Biryani daging sapi slow-cooked porsi nampan untuk 4–6 orang. Daging empuk, rempah Karachi, aroma saffron yang menggugah selera.',
                'price'         => 185000,
                'category'      => 'biryani',
                'image_url'     => 'https://images.unsplash.com/photo-1599043513900-ed6fe01d3833?w=400&q=80',
                'is_available'  => true,
                'is_popular'    => true,
                'is_spicy'      => true,
                'spicy_level'   => 'pedas',
                'coming_soon'   => false,
                'reviews_count' => 48,
                'rating'        => 5.0,
            ],
            [
                'name'          => 'Tikka Boti',
                'description'   => 'Potongan daging marinasi rempah Pakistan, dipanggang dengan teknik tandoor tradisional. Juicy, smoky, dan penuh rasa!',
                'price'         => 0,
                'category'      => 'biryani',
                'image_url'     => 'https://images.unsplash.com/photo-1603360946369-dc9bb6258143?w=400&q=80',
                'is_available'  => false,
                'is_popular'    => false,
                'is_spicy'      => false,
                'spicy_level'   => null,
                'coming_soon'   => true,
                'reviews_count' => 0,
                'rating'        => 0,
            ],
        ];

        foreach ($menus as $menu) {
            MenuItem::create($menu);
        }

        // ===== SEED REVIEWS =====
        $reviews = [
            [
                'reviewer_name' => 'Rizky Pratama',
                'location'      => 'Springhill, Palembang',
                'rating'        => 5,
                'review_text'   => 'Ini biryani terenak yang pernah saya coba di Indonesia! Rempahnya beneran autentik, beda banget sama biryani lokal. Dagingnya empuk banget, sampe copot dari tulang. Wajib balik lagi!',
                'menu_tag'      => 'Biryani Daging Sapi',
                'source'        => 'langsung',
                'is_visible'    => true,
            ],
            [
                'reviewer_name' => 'Sari Dewi',
                'location'      => 'Online Order',
                'rating'        => 5,
                'review_text'   => 'Sudah pesan 3x minggu ini LOL. Biryani ayamnya consistently enak setiap kali saya datang. Pak Fera dan tim selalu ramah dan porsinya gak pelit!',
                'menu_tag'      => 'Biryani Ayam Original',
                'source'        => 'langsung',
                'is_visible'    => true,
            ],
            [
                'reviewer_name' => 'Ahmad Fauzi',
                'location'      => 'TikTok Review',
                'rating'        => 5,
                'review_text'   => 'Viral di TikTok dan ternyata emang worth it! Queue lumayan panjang tapi worth banget. Aroma rempahnya dari jauh udah bikin lapar. Biryani ini beda level dari yang lain di Palembang.',
                'menu_tag'      => 'Biryani Ayam Original',
                'source'        => 'tiktok',
                'is_visible'    => true,
            ],
            [
                'reviewer_name' => 'Nadia Hasanah',
                'location'      => 'Palembang',
                'rating'        => 5,
                'review_text'   => 'Sebagai orang yang pernah tinggal di Karachi, saya bisa bilang ini 95% mirip biryani Pakistan asli. Kalau kangen taste of home, ini adalah jawabannya. Biryani nampannya sempurna buat keluarga!',
                'menu_tag'      => 'Biryani Nampan Daging Sapi',
                'source'        => 'langsung',
                'is_visible'    => true,
            ],
            [
                'reviewer_name' => 'Budi Santoso',
                'location'      => 'Palembang',
                'rating'        => 4,
                'review_text'   => 'Enak banget, tapi memang harus datang on time karena sering sold out sebelum jam 3 sore. Saran: buka pre-order biar lebih teratur. Overall 5/5 untuk rasa!',
                'menu_tag'      => 'Biryani Nampan Ayam',
                'source'        => 'langsung',
                'is_visible'    => true,
            ],
            [
                'reviewer_name' => 'Dinda Amalia',
                'location'      => 'Instagram',
                'rating'        => 5,
                'review_text'   => 'Naan rotinya fresh dan empuk, dicocolin ke kuah biryani itu surga dunia. Keluarga saya borong 10 porsi waktu ada acara dan semua pada minta nambah. Recommended banget!',
                'menu_tag'      => 'Paket Keluarga',
                'source'        => 'instagram',
                'is_visible'    => true,
            ],
        ];

        foreach ($reviews as $review) {
            Review::create($review);
        }
    }
}
