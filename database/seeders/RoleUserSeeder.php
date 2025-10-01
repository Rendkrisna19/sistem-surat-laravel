<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleUserSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            ['name'=>'Admin Pengelola','email'=>'admin@gmail.com','role'=>'ADMIN'],
            ['name'=>'PIC Finance','email'=>'finance@gmail.com','role'=>'FINANCE'],
            ['name'=>'PIC Academic','email'=>'academic@gmail.com','role'=>'ACADEMIC'],
            ['name'=>'Administrasi','email'=>'administrasi@gmail.com','role'=>'ADMINISTRASI'],
        ];

        foreach ($defaults as $d) {
            User::updateOrCreate(
                ['email'=>$d['email']],
                [
                    'name' => $d['name'],
                    'role' => $d['role'],
                    'password' => Hash::make('admin123'), // ganti setelah login pertama
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
