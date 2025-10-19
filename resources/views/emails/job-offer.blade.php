<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Предложение о работе</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .email-container {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #D00E46;
            padding-bottom: 20px;
        }
        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #D00E46;
            margin-bottom: 10px;
        }
        h1 {
            color: #2C3E50;
            font-size: 24px;
            margin-bottom: 20px;
        }
        .greeting {
            font-size: 16px;
            margin-bottom: 20px;
        }
        .content {
            margin-bottom: 30px;
        }
        .vacancy-details {
            background-color: #f8f9fa;
            border-left: 4px solid #D00E46;
            padding: 20px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .vacancy-details h2 {
            color: #D00E46;
            font-size: 20px;
            margin-top: 0;
            margin-bottom: 15px;
        }
        .detail-item {
            margin-bottom: 12px;
        }
        .detail-label {
            font-weight: 600;
            color: #555;
            display: inline-block;
            min-width: 180px;
        }
        .detail-value {
            color: #333;
        }
        .salary-highlight {
            background-color: #fff3cd;
            border: 2px solid #ffc107;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
            text-align: center;
        }
        .salary-highlight .amount {
            font-size: 28px;
            font-weight: bold;
            color: #D00E46;
            margin-bottom: 5px;
        }
        .salary-highlight .note {
            font-size: 14px;
            color: #666;
        }
        .cover-letter {
            background-color: #e8f4f8;
            border-left: 4px solid #0284c7;
            padding: 20px;
            margin: 20px 0;
            border-radius: 4px;
            white-space: pre-wrap;
            line-height: 1.8;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #e9ecef;
            text-align: center;
            font-size: 14px;
            color: #6c757d;
        }
        .company-info {
            margin-top: 20px;
            font-size: 14px;
            color: #666;
        }
        .company-info strong {
            color: #D00E46;
        }
        @media only screen and (max-width: 600px) {
            body {
                padding: 10px;
            }
            .email-container {
                padding: 20px;
            }
            .detail-label {
                display: block;
                margin-bottom: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <div class="logo">ТЕХНОПОЛИС</div>
            <p style="color: #6c757d; margin: 0;">Платформа для поиска талантов</p>
        </div>

        <h1>🎉 Поздравляем! У вас предложение о работе</h1>

        <div class="greeting">
            Здравствуйте, <strong>{{ $application->full_name }}</strong>!
        </div>

        <div class="content">
            <p>Мы рады сообщить, что компания <strong>{{ $application->vacancy->company->name }}</strong> хочет пригласить вас на позицию:</p>
        </div>

        <div class="vacancy-details">
            <h2>{{ $application->vacancy->title }}</h2>
            
            <div class="detail-item">
                <span class="detail-label">🏢 Компания:</span>
                <span class="detail-value">{{ $application->vacancy->company->name }}</span>
            </div>

            @if($application->vacancy->company->address)
            <div class="detail-item">
                <span class="detail-label">📍 Адрес:</span>
                <span class="detail-value">{{ $application->vacancy->company->address }}</span>
            </div>
            @endif

            <div class="detail-item">
                <span class="detail-label">💼 Тип занятости:</span>
                <span class="detail-value">{{ \App\Enums\EmploymentType::safeLabel($application->vacancy->employment_type) }}</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">📊 Уровень опыта:</span>
                <span class="detail-value">{{ \App\Enums\ExperienceLevel::safeLabel($application->vacancy->experience_level) }}</span>
            </div>

            @if($application->vacancy->location)
            <div class="detail-item">
                <span class="detail-label">🌍 Локация:</span>
                <span class="detail-value">{{ $application->vacancy->location }}</span>
            </div>
            @endif
        </div>

        <div class="salary-highlight">
            <div class="amount">{{ number_format($jobOffer->salary_gross, 0, ',', ' ') }} ₽</div>
            <div class="note">Заработная плата до вычета налогов</div>
        </div>

        @if($jobOffer->cover_letter)
        <div class="cover-letter">
            <strong style="color: #0284c7; display: block; margin-bottom: 10px;">💬 Сопроводительное письмо:</strong>
{{ $jobOffer->cover_letter }}
        </div>
        @endif

        <div class="content">
            <p><strong>Следующие шаги:</strong></p>
            <ol>
                <li>Внимательно ознакомьтесь с условиями предложения</li>
                <li>Свяжитесь с HR-менеджером компании для уточнения деталей</li>
                <li>Обсудите дату начала работы и другие организационные вопросы</li>
            </ol>
        </div>

        <div class="company-info">
            <p><strong>Контактная информация компании:</strong></p>
            @if($application->vacancy->company->contact_email)
            <p>📧 Email: <a href="mailto:{{ $application->vacancy->company->contact_email }}">{{ $application->vacancy->company->contact_email }}</a></p>
            @endif
            @if($application->vacancy->company->contact_phone)
            <p>📞 Телефон: {{ $application->vacancy->company->contact_phone }}</p>
            @endif
        </div>

        <div class="footer">
            <p>С уважением,<br><strong>Команда Технополис HR Platform</strong></p>
            <p style="font-size: 12px; color: #999; margin-top: 20px;">
                Это автоматическое письмо. Пожалуйста, не отвечайте на него.<br>
                Для связи используйте контактные данные компании, указанные выше.
            </p>
        </div>
    </div>
</body>
</html>

