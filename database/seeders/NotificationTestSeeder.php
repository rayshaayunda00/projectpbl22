<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Notification;
use App\Models\User;

class NotificationTestSeeder extends Seeder
{
    public function run()
    {
        // Ambil semua user
        $users = User::all();

        if ($users->isEmpty()) {
            $this->command->info('No users found! Please run UserSeeder first.');
            return;
        }

        foreach ($users as $user) {
            // Buat notifikasi produk
            Notification::create([
                'user_id' => $user->id,
                'type' => 'produk',
                'title' => 'Produk Baru Tersedia!',
                'message' => 'Tas Rajut Premium telah ditambahkan ke katalog kami',
                'data' => json_encode(['product_id' => 1]),
                'is_read' => false,
                'created_at' => now()->subHours(2)
            ]);

            // Buat notifikasi pesanan
            Notification::create([
                'user_id' => $user->id,
                'type' => 'pesanan',
                'title' => 'Pesanan Dikonfirmasi',
                'message' => 'Pesanan #INV20240001 telah dikonfirmasi dan sedang diproses',
                'data' => json_encode(['order_id' => 1]),
                'is_read' => false,
                'created_at' => now()->subHours(1)
            ]);

            // Buat notifikasi chat
            Notification::create([
                'user_id' => $user->id,
                'type' => 'chat',
                'title' => 'Pesan Baru dari Admin',
                'message' => 'Admin mengirim pesan baru di chat',
                'data' => json_encode(['chat_id' => 1]),
                'is_read' => false,
                'created_at' => now()->subMinutes(30)
            ]);

            // Buat beberapa notifikasi yang sudah dibaca
            Notification::create([
                'user_id' => $user->id,
                'type' => 'produk',
                'title' => 'Produk Best Seller',
                'message' => 'Tas Rajut Anak sekarang menjadi best seller!',
                'data' => json_encode(['product_id' => 2]),
                'is_read' => true,
                'created_at' => now()->subDays(1)
            ]);
        }

        $this->command->info('Test notifications created successfully!');
    }
}