<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Pet;
use App\Models\Accessory;
use App\Models\Event;
use App\Models\Service;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // --- 1. KHỞI TẠO TÀI KHOẢN ---
        User::updateOrCreate(
            ['email' => 'phuchong@gmail.com'],
            [
                'name' => 'Admin Phuc',
                'role' => 'admin',
                'password' => Hash::make('12345678'),
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => Hash::make('password')]
        );

        // --- 2. PHỤ KIỆN & THỨC ĂN ---
        $accessories = [
            ['name' => 'Thức ăn Royal Canin 2kg', 'type' => 'food', 'price' => 450000, 'stock' => 20, 'image' => '/images/food1.jpg'],
            ['name' => 'Vòng cổ da cao cấp', 'type' => 'accessory', 'price' => 120000, 'stock' => 50, 'image' => '/images/collar.jpg'],
            ['name' => 'Balo phi hành gia', 'type' => 'accessory', 'price' => 350000, 'stock' => 10, 'image' => '/images/backpack.jpg'],
        ];
        foreach ($accessories as $item) {
            Accessory::updateOrCreate(['name' => $item['name']], array_merge($item, ['description' => 'Sản phẩm chất lượng cao cho thú cưng.']));
        }

        // --- 3. DANH SÁCH THÚ CƯNG ---
        $pets = [
            ['name' => 'Buddy', 'type' => 'Dog', 'price' => 1500000, 'image' => '/images/7.jpg'],
            ['name' => 'Luna', 'type' => 'Cat', 'price' => 1200000, 'image' => '/images/9.jpg'],
            ['name' => 'Charlie', 'type' => 'Dog', 'price' => 1800000, 'image' => '/images/10.jpg'],
            ['name' => 'Milo', 'type' => 'Cat', 'price' => 900000, 'image' => '/images/11.jpg'],
            ['name' => 'Bella', 'type' => 'Dog', 'price' => 2000000, 'image' => '/images/12.jpg'],
        ];
        foreach ($pets as $pet) {
            Pet::updateOrCreate(['name' => $pet['name']], array_merge($pet, ['status' => 'available']));
        }

        // --- 4. SỰ KIỆN NỔI BẬT ---
        Event::updateOrCreate(
            ['title' => 'Triển lãm chó thuần chủng'],
            [
                'description' => 'Giao lưu các giống chó thuần chủng và tư vấn chăm sóc sức khỏe.',
                'start_date' => now()->addDays(7),
                'end_date' => now()->addDays(7)->addHours(6),
                'image' => '/images/1.jpg'
            ]
        );

        // --- 5. DỊCH VỤ SPA (Gọn gàng & Chuyên nghiệp) ---
        $spaDesc = "THIÊN ĐƯỜNG CHĂM SÓC THÚ CƯNG\n\n"
                 . "Nơi bé cưng được yêu thương như ở nhà với dịch vụ tận tâm:\n"
                 . "• Tắm spa thư giãn với sữa tắm cao cấp\n"
                 . "• Cắt tỉa & tạo kiểu lông chuyên nghiệp\n"
                 . "• Vệ sinh toàn diện (tai, móng, răng miệng)\n"
                 . "• Khách sạn thú cưng thoáng mát, sạch sẽ\n\n"
                 . "Cam kết mang lại sự thoải mái nhất, giảm stress cho bé yêu của bạn.";

        Service::updateOrCreate(
            ['title' => 'Dịch vụ Spa & Chăm sóc toàn diện'],
            [
                'description' => $spaDesc,
                'price' => 250000,
                'image' => '/images/3.jpg'
            ]
        );
    }
}