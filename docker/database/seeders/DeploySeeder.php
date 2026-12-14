<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\TopupPackage;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DeploySeeder extends Seeder
{
    public function run(): void
    {
        // Isi katalog hanya saat database masih kosong.
        if (Game::count() === 0) {
            $this->call(TopupPackageSeeder::class);
            TopupPackage::query()->update(['stock' => 100]);
        }

        $email = config('services.admin.email');
        $password = config('services.admin.password');

        if ($email && $password && ! User::where('email', $email)->exists()) {
            $user = new User;
            $user->forceFill([
                'name' => 'Admin TopUpZone',
                'email' => $email,
                'password' => Hash::make($password),
                'is_admin' => true,
            ])->save();
        }
    }
}
