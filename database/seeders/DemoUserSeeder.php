<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    /**
     * Demo login per role for the public portfolio deployment.
     * Password comes from DEMO_USER_PASSWORD in .env.
     */
    public function run()
    {
        $password = env('DEMO_USER_PASSWORD');
        if (! $password) {
            $this->command->error('DEMO_USER_PASSWORD is not set in .env');
            return;
        }

        $users = [
            1 => ['Demo Kaprodi', 'kaprodi@rpkps.demo'],
            2 => ['Demo Akademik', 'akademik@rpkps.demo'],
            3 => ['Demo Dosen', 'dosen@rpkps.demo'],
            4 => ['Demo Mahasiswa', 'mahasiswa@rpkps.demo'],
        ];

        foreach ($users as $roleId => [$name, $email]) {
            User::updateOrCreate(
                ['email' => $email],
                ['name' => $name, 'role_id' => $roleId, 'password' => Hash::make($password)]
            );
        }
    }
}
