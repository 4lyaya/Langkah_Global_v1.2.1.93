<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Admin;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create specific users with factories
        $this->createSpecificUsers();

        // Create additional random users
        $this->createRandomUsers();

        $this->command->info('🎉 Database seeded successfully!');
        $this->displayLoginInfo();
    }

    private function createSpecificUsers()
    {
        // 1. Super Admin - Akmal Raditya Wijaya
        $superAdmin = User::factory()->create([
            'name' => 'Akmal Raditya Wijaya',
            'username' => '4Lyaya__',
            'email' => 'akmalraditya@gmail.com',
            'phone' => '081234567890',
            'password' => Hash::make('password'),
            'birthdate' => '2008-10-28',
            'profile_photo' => null,
            'bio' => 'Full-stack developer passionate about clean code, scalable architecture, and meaningful digital experiences.',
            'website' => 'https://byarw.vercel.app/',
            'language' => 'en',
            'is_private' => false,
            'dark_mode' => false,
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ]);

        Admin::factory()
            ->forUser($superAdmin)
            ->superAdmin()
            ->create();

        // 2. Admin - Raditya Syarif Hidayatullah
        $raditya = User::factory()->create([
            'name' => 'Raditya Syarif Hidayatullah',
            'username' => 'Fenic',
            'email' => 'raditya@gmail.com',
            'phone' => '081234567894',
            'password' => Hash::make('password'),
            'birthdate' => '2008-05-15',
            'profile_photo' => null,
            'bio' => 'Design Artist and Game Programmer passionate about creating immersive visual experiences and interactive gameplay.',
            'website' => null,
            'language' => 'id',
            'is_private' => false,
            'dark_mode' => true,
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ]);

        Admin::factory()
            ->forUser($raditya)
            ->withPermissions(['manage_posts', 'manage_comments', 'view_analytics'])
            ->create();

        // 3. Admin - Aji Putra Pratama
        $aji = User::factory()->create([
            'name' => 'Aji Putra Pratama',
            'username' => 'Yazan',
            'email' => 'aji@gmail.com',
            'phone' => '081234567895',
            'password' => Hash::make('password'),
            'birthdate' => '2008-03-20',
            'profile_photo' => null,
            'bio' => 'Fullstack Developer specializing in modern web technologies and scalable application architecture.',
            'website' => 'https://yazan.dev',
            'language' => 'id',
            'is_private' => false,
            'dark_mode' => false,
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ]);

        Admin::factory()
            ->forUser($aji)
            ->withPermissions(['manage_posts', 'manage_comments', 'manage_users', 'view_analytics'])
            ->create();

        // 4. Admin - Rasya Ifqian Nezqi
        $rasya = User::factory()->create([
            'name' => 'Rasya Ifqian Nezqi',
            'username' => 'Gyro',
            'email' => 'rasya@gmail.com',
            'phone' => '081234567896',
            'password' => Hash::make('password'),
            'birthdate' => '2008-08-12',
            'profile_photo' => null,
            'bio' => 'Graphic Designer and 3D Digital Artist creating stunning visual art and immersive digital experiences.',
            'website' => 'https://gyro-art.portfolio',
            'language' => 'id',
            'is_private' => true,
            'dark_mode' => true,
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ]);

        Admin::factory()
            ->forUser($rasya)
            ->withPermissions(['manage_posts', 'manage_comments', 'view_analytics'])
            ->create();

        // 5. Admin - Uno Fathir Ar Royyan Kindy
        $uno = User::factory()->create([
            'name' => 'Uno Fathir Ar Royyan Kindy',
            'username' => 'Liu_Kindy',
            'email' => 'uno@gmail.com',
            'phone' => '081234567897',
            'password' => Hash::make('password'),
            'birthdate' => '2008-11-25',
            'profile_photo' => null,
            'bio' => 'Game Designer, Graphic Designer, and 3D Digital Artist passionate about creating engaging interactive experiences.',
            'website' => 'https://liukindy.art',
            'language' => 'id',
            'is_private' => false,
            'dark_mode' => false,
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ]);

        Admin::factory()
            ->forUser($uno)
            ->withPermissions(['manage_posts', 'manage_comments', 'view_analytics'])
            ->create();

        // Regular Users
        $this->createRegularUsers();
    }

    private function createRegularUsers()
    {
        // Regular Users menggunakan factory dengan create langsung
        User::factory()->create([
            'name' => 'Mahiru Shiina',
            'username' => 'Mahsii',
            'email' => 'mahirushiina@gmail.com',
            'phone' => '089876543210',
            'password' => Hash::make('password'),
            'birthdate' => '2008-12-03',
            'profile_photo' => null,
            'bio' => 'Casual user who loves sharing thoughts and exploring new ideas.',
            'website' => null,
            'language' => 'en',
            'is_private' => false,
            'dark_mode' => false,
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ]);

        User::factory()->create([
            'name' => 'Ahmad Adly Febryanto',
            'username' => 'Nokami',
            'email' => 'adly@gmail.com',
            'phone' => '081234567891',
            'password' => Hash::make('password'),
            'birthdate' => '2008-02-09',
            'profile_photo' => null,
            'bio' => 'Passionate developer who loves coding and exploring new tech.',
            'website' => 'https://nokami.dev',
            'language' => 'id',
            'is_private' => false,
            'dark_mode' => true,
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ]);

        User::factory()->create([
            'name' => 'Irsyadi Bagas',
            'username' => 'Irusha',
            'email' => 'bagas@gmail.com',
            'phone' => '081234567892',
            'password' => Hash::make('password'),
            'birthdate' => '2008-07-21',
            'profile_photo' => null,
            'bio' => 'A creative thinker who enjoys solving problems and building new things.',
            'website' => 'https://irusha.dev',
            'language' => 'id',
            'is_private' => true,
            'dark_mode' => false,
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ]);
    }

    private function createRandomUsers()
    {
        // Create 10 additional random users
        User::factory()->count(100)->create();

        // Create 3 random admin users
        User::factory()
            ->count(20)
            ->admin()
            ->create();
    }

    private function displayLoginInfo()
    {
        $this->command->info('');
        $this->command->info('👑 SUPER ADMIN ACCOUNTS:');
        $this->command->info('   Email: akmalraditya@gmail.com');
        $this->command->info('   Password: password');
        $this->command->info('   Permissions: Full Access');
        $this->command->info('');

        $this->command->info('🛡️ ADMIN ACCOUNTS:');
        $this->command->info('   1. Raditya Syarif (Fenic) - raditya@gmail.com / password');
        $this->command->info('   2. Aji Putra (Yazan) - aji@gmail.com / password');
        $this->command->info('   3. Rasya Ifqian (Gyro) - rasya@gmail.com / password');
        $this->command->info('   4. Uno Fathir (Liu_Kindy) - uno@gmail.com / password');
        $this->command->info('');

        $this->command->info('👤 REGULAR USER ACCOUNTS (Password: password):');
        $this->command->info('   • mahirushiina@gmail.com');
        $this->command->info('   • adly@gmail.com');
        $this->command->info('   • bagas@gmail.com');
        $this->command->info('');
        $this->command->info('📊 Summary: 1 Super Admin + 4 Specific Admins + 3 Regular Users + 10 Random Users + 3 Random Admins = 21 Total Users');
    }
}
