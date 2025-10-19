<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Тест SMTP</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #D00E46 0%, #8B4513 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .success-icon {
            font-size: 48px;
            color: #28a745;
            text-align: center;
            margin-bottom: 20px;
        }
        .button {
            display: inline-block;
            background: #D00E46;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🎉 ТЕХНОПОЛИС HR</h1>
        <p>Тест SMTP подключения</p>
    </div>
    
    <div class="content">
        <div class="success-icon">✅</div>
        
        <h2>Поздравляем!</h2>
        <p>Если вы получили это письмо, значит <strong>SMTP настроен правильно</strong> и работает корректно!</p>
        
        <h3>Что это означает:</h3>
        <ul>
            <li>✅ SMTP сервер подключен</li>
            <li>✅ Аутентификация прошла успешно</li>
            <li>✅ Письма отправляются корректно</li>
            <li>✅ Система готова к работе</li>
        </ul>
        
        <p>Теперь вы можете использовать почтовые уведомления в вашей HR-платформе ТЕХНОПОЛИС.</p>
        
        <p><strong>Время отправки:</strong> {{ now()->format('d.m.Y H:i:s') }}</p>
        
        <hr style="margin: 30px 0; border: none; border-top: 1px solid #ddd;">
        
        <p style="color: #666; font-size: 14px;">
            Это автоматическое тестовое письмо от системы ТЕХНОПОЛИС HR Platform.
        </p>
    </div>
</body>
</html>
