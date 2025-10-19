<?php

namespace Database\Seeders;

use App\Models\Platform;
use Illuminate\Database\Seeder;

class PlatformSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $platforms = [
            [
                'name' => 'АЛАБУШЕВО',
                'description' => 'Площадка Алабушево - инновационный кластер',
                'is_active' => true,
            ],
            [
                'name' => 'ПЕЧАТНИКИ',
                'description' => 'Площадка Печатники - промышленная зона',
                'is_active' => true,
            ],
            [
                'name' => 'РУДНЕВО',
                'description' => 'Площадка Руднево - технопарк',
                'is_active' => true,
            ],
            [
                'name' => 'МИКРОН',
                'description' => 'Площадка Микрон - микроэлектроника',
                'is_active' => true,
            ],
            [
                'name' => 'АНГСТРЕМ',
                'description' => 'Площадка Ангстрем - микроэлектроника',
                'is_active' => true,
            ],
            [
                'name' => 'МИЭТ',
                'description' => 'Площадка МИЭТ - образовательный кластер',
                'is_active' => true,
            ],
        ];

        foreach ($platforms as $platform) {
            Platform::create($platform);
        }
    }
}

