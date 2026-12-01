<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Status;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['user', 'admin'] as $name) {
            Role::firstOrCreate(['name' => $name]);
        }

        foreach (['pending', 'approved', 'rejected', 'processed'] as $name) {
            Status::firstOrCreate(['name' => $name]);
        }

        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'role_id' => Role::where('name', 'admin')->value('id'),
                'name' => 'Admin',
                'password' => 'Admin12345',
            ]
        );

        $this->call([NewsSeeder::class, GallerySeeder::class]);
    }
}
