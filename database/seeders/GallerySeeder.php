<?php

namespace Database\Seeders;

use App\Models\GalleryRequest;
use App\Models\Status;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $approved = Status::where('name', 'approved')->value('id');

        foreach (['5', '1', '2', '3', '4'] as $i => $name) {
            $photo = GalleryRequest::firstOrNew(['image_path' => 'img/jpg/'.$name.'.jpg']);

            $photo->forceFill([
                'status_id' => $approved,
                'created_at' => now()->subMinutes($i),
            ])->save();
        }
    }
}
