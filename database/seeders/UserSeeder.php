<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Создаем администратора ОЭЗ
        User::create([
            'name' => 'admin',
            'email' => 'admin@technopolis.ru',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'full_name' => 'Администратор Технополиса',
            'phone' => '+7 (495) 123-45-67',
            'is_active' => true,
        ]);

        // Получаем компании для привязки HR пользователей
        $mikronCompany = Company::where('name', 'ПАО "Микрон"')->first();
        $angstremCompany = Company::where('name', 'АО "Ангстрем"')->first();

        // Создаем HR пользователей и привязываем к компаниям
        if ($mikronCompany) {
            User::create([
                'name' => 'hr_mikron',
                'email' => 'hr@mikron.ru',
                'password' => Hash::make('password'),
                'role' => 'hr',
                'company_id' => $mikronCompany->id,
                'full_name' => 'Иванова Анна Петровна',
                'phone' => '+7 (495) 234-56-78',
                'is_active' => true,
            ]);
        }

        if ($angstremCompany) {
            User::create([
                'name' => 'hr_angstrem',
                'email' => 'hr@angstrem.ru',
                'password' => Hash::make('password'),
                'role' => 'hr',
                'company_id' => $angstremCompany->id,
                'full_name' => 'Петров Сергей Иванович',
                'phone' => '+7 (495) 345-67-89',
                'is_active' => true,
            ]);
        }

        // Создаем представителя вуза
        User::create([
            'name' => 'university_miet',
            'email' => 'career@miet.ru',
            'password' => Hash::make('password'),
            'role' => 'university',
            'full_name' => 'Сидорова Мария Владимировна',
            'phone' => '+7 (495) 456-78-90',
            'is_active' => true,
        ]);

        // Создаем дополнительных HR пользователей для других компаний
        $techInnovationsCompany = Company::where('name', 'ООО "Технополис Инновации"')->first();
        if ($techInnovationsCompany) {
            User::create([
                'name' => 'hr_tech_innovations',
                'email' => 'hr@technopolis-innovations.ru',
                'password' => Hash::make('password'),
                'role' => 'hr',
                'company_id' => $techInnovationsCompany->id,
                'full_name' => 'Козлов Дмитрий Александрович',
                'phone' => '+7 (495) 456-78-90',
                'is_active' => true,
            ]);
        }

        // Создаем еще одного представителя ВУЗа
        User::create([
            'name' => 'university_mgpu',
            'email' => 'career@mgpu.ru',
            'password' => Hash::make('password'),
            'role' => 'university',
            'full_name' => 'Волков Алексей Николаевич',
            'phone' => '+7 (495) 567-89-01',
            'is_active' => true,
        ]);

        // Создаем тестового соискателя
        User::create([
            'name' => 'applicant_test',
            'email' => 'applicant@example.com',
            'password' => Hash::make('password'),
            'role' => 'applicant',
            'full_name' => 'Тимошев Рифат Наильевич',
            'phone' => '+7 (999) 123-45-67',
            'is_active' => true,
        ]);

        $this->command->info('Созданы пользователи с привязкой к компаниям.');
    }
}

