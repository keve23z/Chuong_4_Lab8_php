<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Profile;

class UserProfileSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Nguyễn Văn A',
            'email' => 'vana@example.com',
        ]);

        Profile::create([
            'user_id' => $user->id,
            'address' => '123 Đường ABC, Hà Nội',
            'phone' => '0123456789',
        ]);
    }
}
