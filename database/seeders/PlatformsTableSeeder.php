<?php

namespace Database\Seeders;

use App\Models\Platform;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlatformsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $platforms = [
            'PC',
            'PlayStation 4',
            'PlayStation 5',
            'Xbox One',
            'Xbox Series X',
            'Nintendo Switch',
        ];

        foreach ($platforms as $platform) {
            $newPlatform = new Platform();

            $newPlatform->name = $platform;

            $newPlatform->save();
        }
    }
}
