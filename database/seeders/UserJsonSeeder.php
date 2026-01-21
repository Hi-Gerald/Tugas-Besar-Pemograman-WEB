<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserJsonSeeder extends Seeder
{
    public function run(): void
    {
        $json = file_get_contents(base_path('user.json'));
        $users = json_decode($json, true);

        // Hapus semua user lama tanpa melanggar FK (hindari TRUNCATE)
        \DB::table('users')->delete();

        foreach ($users as $user) {
            User::create([
                'name' => $user['name'],
                'email' => $user['email'],
                'password' => Hash::make($user['password']),
                'role' => $user['role'],
                'email_verified_at' => now(),
            ]);
        }
    }
}
