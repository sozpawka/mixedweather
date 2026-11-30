<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Status;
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
    }
}