<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Platform;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Получаем первую площадку (должна быть создана в PlatformSeeder)
        $platform = Platform::first();

        if (!$platform) {
            $this->command->error('Площадка не найдена. Сначала запустите PlatformSeeder.');
            return;
        }

        // Создаем тестовые компании
        $companies = [
            [
                'name' => 'ПАО "Микрон"',
                'inn' => '7712014560',
                'description' => 'Ведущий российский производитель микроэлектроники и интегральных схем.',
                'contact_person' => 'Иванова Анна Петровна',
                'phone' => '+7 (495) 234-56-78',
                'email' => 'hr@mikron.ru',
                'website' => 'https://mikron.ru',
                'platform_id' => $platform->id,
                'status' => 'approved',
                'approved_at' => now(),
            ],
            [
                'name' => 'АО "Ангстрем"',
                'inn' => '7712345678',
                'description' => 'Разработка и производство полупроводниковых приборов и интегральных схем.',
                'contact_person' => 'Петров Сергей Иванович',
                'phone' => '+7 (495) 345-67-89',
                'email' => 'hr@angstrem.ru',
                'website' => 'https://angstrem.ru',
                'platform_id' => $platform->id,
                'status' => 'approved',
                'approved_at' => now(),
            ],
            [
                'name' => 'ООО "Технополис Инновации"',
                'inn' => '7713456789',
                'description' => 'Инновационная компания в области IT-решений и разработки ПО.',
                'contact_person' => 'Козлов Дмитрий Александрович',
                'phone' => '+7 (495) 456-78-90',
                'email' => 'info@technopolis-innovations.ru',
                'website' => 'https://technopolis-innovations.ru',
                'platform_id' => $platform->id,
                'status' => 'approved',
                'approved_at' => now(),
            ],
            [
                'name' => 'АО "Московский завод электроники"',
                'inn' => '7714567890',
                'description' => 'Производство электронных компонентов и приборов.',
                'contact_person' => 'Смирнова Елена Васильевна',
                'phone' => '+7 (495) 567-89-01',
                'email' => 'hr@mze.ru',
                'website' => 'https://mze.ru',
                'platform_id' => $platform->id,
                'status' => 'pending',
            ],
        ];

        foreach ($companies as $companyData) {
            Company::create($companyData);
        }

        $this->command->info('Создано ' . count($companies) . ' компаний.');
    }
}
