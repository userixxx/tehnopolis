<?php

namespace Database\Seeders;

use App\Models\Vacancy;
use App\Models\Company;
use App\Models\Specialization;
use App\Enums\VacancyStatus;
use Illuminate\Database\Seeder;

class VacancySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Получаем компании и специализации
        $mikronCompany = Company::where('name', 'ПАО "Микрон"')->first();
        $angstremCompany = Company::where('name', 'АО "Ангстрем"')->first();
        $techInnovationsCompany = Company::where('name', 'ООО "Технополис Инновации"')->first();
        
        $itSpecialization = Specialization::where('name', 'IT')->first();
        $electronicsSpecialization = Specialization::where('name', 'Микроэлектроника')->first();

        if (!$mikronCompany || !$angstremCompany || !$techInnovationsCompany) {
            $this->command->error('Компании не найдены. Сначала запустите CompanySeeder.');
            return;
        }

        if (!$itSpecialization || !$electronicsSpecialization) {
            $this->command->error('Специализации не найдены. Сначала запустите SpecializationSeeder.');
            return;
        }

        $vacancies = [
            // Вакансии Микрона
            [
                'title' => 'Инженер-разработчик микросхем',
                'description' => 'Разработка и проектирование интегральных схем для различных применений. Работа с CAD-системами, моделирование и верификация проектов.',
                'requirements' => json_encode(['Высшее техническое образование в области электроники или микроэлектроники', 'Опыт работы с CAD-системами (Cadence, Synopsys)', 'Знание языков программирования VHDL/Verilog']),
                'responsibilities' => json_encode(['Проектирование микросхем', 'Моделирование и верификация', 'Работа с техпроцессами', 'Взаимодействие с производственными подразделениями']),
                'work_location' => 'Москва, Зеленоград',
                'salary_range' => '80000-150000',
                'company_id' => $mikronCompany->id,
                'specialization_id' => $electronicsSpecialization->id,
                'platform_id' => $mikronCompany->platform_id,
                'status' => VacancyStatus::PUBLISHED->value,
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Стажер-инженер',
                'description' => 'Стажировка в области разработки полупроводниковых приборов. Изучение современных технологий и участие в реальных проектах.',
                'requirements' => json_encode(['Студент 3-5 курса технического вуза по специальности "Электроника" или "Микроэлектроника"', 'Базовые знания физики полупроводников']),
                'responsibilities' => json_encode(['Изучение технологических процессов', 'Помощь в проектировании', 'Проведение измерений и тестирования']),
                'work_location' => 'Москва, Зеленоград',
                'salary_range' => '25000',
                'company_id' => $mikronCompany->id,
                'specialization_id' => $electronicsSpecialization->id,
                'platform_id' => $mikronCompany->platform_id,
                'status' => VacancyStatus::PUBLISHED->value,
                'published_at' => now()->subDays(3),
            ],
            
            // Вакансии Ангстрема
            [
                'title' => 'Frontend разработчик',
                'description' => 'Разработка пользовательских интерфейсов для систем управления производством и контроля качества.',
                'requirements' => json_encode(['Опыт разработки на React/Vue.js', 'Знание TypeScript', 'Опыт работы с REST API', 'Понимание принципов UI/UX дизайна']),
                'responsibilities' => json_encode(['Разработка компонентов интерфейса', 'Интеграция с backend API', 'Оптимизация производительности', 'Тестирование']),
                'work_location' => 'Москва, Зеленоград',
                'salary_range' => '90000-180000',
                'company_id' => $angstremCompany->id,
                'specialization_id' => $itSpecialization->id,
                'platform_id' => $angstremCompany->platform_id,
                'status' => VacancyStatus::PUBLISHED->value,
                'published_at' => now()->subDays(7),
            ],
            [
                'title' => 'Backend разработчик (Python)',
                'description' => 'Разработка серверной части систем управления производственными процессами и аналитики.',
                'requirements' => json_encode(['Опыт разработки на Python (Django/FastAPI)', 'Знание PostgreSQL', 'Опыт работы с Docker', 'Понимание микросервисной архитектуры']),
                'responsibilities' => json_encode(['Разработка API', 'Работа с базами данных', 'Интеграция с внешними системами', 'Оптимизация производительности']),
                'work_location' => 'Москва, Зеленоград',
                'salary_range' => '100000-200000',
                'company_id' => $angstremCompany->id,
                'specialization_id' => $itSpecialization->id,
                'platform_id' => $angstremCompany->platform_id,
                'status' => VacancyStatus::PUBLISHED->value,
                'published_at' => now()->subDays(10),
            ],

            // Вакансии Технополис Инновации
            [
                'title' => 'QA Engineer',
                'description' => 'Тестирование мобильных приложений и веб-платформ. Автоматизация тестирования и обеспечение качества продукта.',
                'requirements' => json_encode(['Опыт ручного и автоматизированного тестирования', 'Знание Selenium, Postman', 'Базовые знания программирования']),
                'responsibilities' => json_encode(['Написание тест-планов', 'Проведение тестирования', 'Создание автотестов', 'Анализ багов']),
                'work_location' => 'Москва',
                'salary_range' => '70000-140000',
                'company_id' => $techInnovationsCompany->id,
                'specialization_id' => $itSpecialization->id,
                'platform_id' => $techInnovationsCompany->platform_id,
                'status' => VacancyStatus::PUBLISHED->value,
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Стажер Frontend разработчик',
                'description' => 'Стажировка по разработке пользовательских интерфейсов. Изучение современных фреймворков и участие в проектах.',
                'requirements' => json_encode(['Базовые знания HTML, CSS, JavaScript', 'Обучаемость и желание развиваться в области frontend разработки']),
                'responsibilities' => json_encode(['Изучение React/Vue.js', 'Работа с дизайн-системами', 'Помощь в разработке компонентов']),
                'work_location' => 'Москва',
                'salary_range' => '30000',
                'company_id' => $techInnovationsCompany->id,
                'specialization_id' => $itSpecialization->id,
                'platform_id' => $techInnovationsCompany->platform_id,
                'status' => VacancyStatus::PUBLISHED->value,
                'published_at' => now()->subDays(1),
            ],
        ];

        foreach ($vacancies as $vacancyData) {
            Vacancy::create($vacancyData);
        }

        $this->command->info('Создано ' . count($vacancies) . ' вакансий.');
    }
}