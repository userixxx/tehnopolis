<?php

namespace Database\Seeders;

use App\Models\Specialization;
use Illuminate\Database\Seeder;

class SpecializationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $specializations = [
            [
                'name' => 'HR',
                'description' => 'Управление персоналом',
                'is_active' => true,
            ],
            [
                'name' => 'IT',
                'description' => 'Информационные технологии',
                'is_active' => true,
            ],
            [
                'name' => 'Административная работа',
                'description' => 'Административные должности',
                'is_active' => true,
            ],
            [
                'name' => 'Другое',
                'description' => 'Прочие специальности',
                'is_active' => true,
            ],
            [
                'name' => 'Логистика',
                'description' => 'Логистика и снабжение',
                'is_active' => true,
            ],
            [
                'name' => 'Маркетинг',
                'description' => 'Маркетинг и реклама',
                'is_active' => true,
            ],
            [
                'name' => 'Медицина',
                'description' => 'Медицинские специальности',
                'is_active' => true,
            ],
            [
                'name' => 'Микроэлектроника',
                'description' => 'Микроэлектроника и полупроводники',
                'is_active' => true,
            ],
            [
                'name' => 'Продажи',
                'description' => 'Продажи и клиентский сервис',
                'is_active' => true,
            ],
            [
                'name' => 'Производство',
                'description' => 'Производство и инженерия',
                'is_active' => true,
            ],
            [
                'name' => 'Финансы',
                'description' => 'Финансы и бухгалтерия',
                'is_active' => true,
            ],
            [
                'name' => 'Юриспруденция',
                'description' => 'Юридические специальности',
                'is_active' => true,
            ],
        ];

        foreach ($specializations as $specialization) {
            Specialization::create($specialization);
        }
    }
}

