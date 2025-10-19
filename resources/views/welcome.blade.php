<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>ТЕХНОПОЛИС - HR Платформа</title>
        
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
        
        <!-- Material Icons -->
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
        
        <!-- Styles -->
        <link rel="stylesheet" href="{{ asset('css/technopolis.css') }}">
        
        <style>
            body {
                font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
                background: linear-gradient(135deg, #f8f9fa 0%, #fff5f5 100%);
                margin: 0;
                padding: 0;
                min-height: 100vh;
            }
            
            .welcome-container {
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 40px 20px;
            }
            
            .welcome-header {
                width: 100%;
                max-width: 1200px;
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 60px;
            }
            
            .welcome-logo {
                display: flex;
                align-items: center;
                gap: 15px;
            }
            
            .welcome-logo img {
                height: 50px;
                width: auto;
            }
            
            .welcome-logo-text {
                font-size: 1.5rem;
                font-weight: 700;
                color: var(--red);
            }
            
            .welcome-nav {
                display: flex;
                gap: 20px;
                align-items: center;
            }
            
            .welcome-nav a {
                padding: 12px 24px;
                border-radius: 8px;
                text-decoration: none;
                font-weight: 500;
                transition: all 0.3s ease;
                display: flex;
                align-items: center;
                gap: 8px;
            }
            
            .welcome-nav .nav-login {
                color: var(--textColor);
                border: 1px solid var(--lightGray);
            }
            
            .welcome-nav .nav-login:hover {
                background: var(--grayBg);
                border-color: var(--red);
            }
            
            .welcome-nav .nav-register {
                background: var(--red);
                color: white;
                border: 1px solid var(--red);
            }
            
            .welcome-nav .nav-register:hover {
                background: var(--brown);
                border-color: var(--brown);
            }
            
            .welcome-main {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 100%;
                max-width: 1200px;
                gap: 60px;
            }
            
            .welcome-content {
                flex: 1;
                max-width: 600px;
            }
            
            .welcome-title {
                font-size: 3.5rem;
                font-weight: 700;
                color: var(--textColor);
                margin-bottom: 20px;
                line-height: 1.1;
            }
            
            .welcome-subtitle {
                font-size: 1.3rem;
                color: var(--textGray);
                margin-bottom: 40px;
                line-height: 1.6;
            }
            
            .welcome-features {
                list-style: none;
                padding: 0;
                margin-bottom: 40px;
            }
            
            .welcome-features li {
                display: flex;
                align-items: center;
                gap: 15px;
                margin-bottom: 20px;
                padding: 15px 0;
                position: relative;
            }
            
            .welcome-features li::before {
                content: '';
                position: absolute;
                left: 20px;
                top: 0;
                bottom: 0;
                width: 2px;
                background: var(--lightGray);
            }
            
            .welcome-features li:first-child::before {
                top: 50%;
            }
            
            .welcome-features li:last-child::before {
                bottom: 50%;
            }
            
            .welcome-feature-icon {
                width: 40px;
                height: 40px;
                background: var(--lightRose);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                color: var(--red);
                font-size: 1.2rem;
                position: relative;
                z-index: 1;
            }
            
            .welcome-feature-text {
                color: var(--textColor);
                font-size: 1.1rem;
                line-height: 1.5;
            }
            
            .welcome-actions {
                display: flex;
                gap: 20px;
                flex-wrap: wrap;
            }
            
            .welcome-btn {
                padding: 15px 30px;
                border-radius: 12px;
                text-decoration: none;
                font-weight: 600;
                font-size: 1.1rem;
                transition: all 0.3s ease;
                display: flex;
                align-items: center;
                gap: 10px;
            }
            
            .welcome-btn-primary {
                background: var(--red);
                color: white;
                border: 2px solid var(--red);
            }
            
            .welcome-btn-primary:hover {
                background: var(--brown);
                border-color: var(--brown);
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(208, 14, 70, 0.3);
            }
            
            .welcome-btn-secondary {
                background: white;
                color: var(--red);
                border: 2px solid var(--red);
            }
            
            .welcome-btn-secondary:hover {
                background: var(--lightRose);
                transform: translateY(-2px);
            }
            
            .welcome-visual {
                flex: 1;
                max-width: 500px;
                position: relative;
            }
            
            .welcome-visual-bg {
                background: linear-gradient(135deg, var(--red) 0%, var(--brown) 100%);
                border-radius: 20px;
                padding: 60px 40px;
                text-align: center;
                color: white;
                position: relative;
                overflow: hidden;
            }
            
            .welcome-visual-bg::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="0.5"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
                opacity: 0.3;
            }
            
            .welcome-visual-content {
                position: relative;
                z-index: 1;
            }
            
            .welcome-visual-icon {
                font-size: 4rem;
                margin-bottom: 20px;
                opacity: 0.9;
            }
            
            .welcome-visual-title {
                font-size: 1.8rem;
                font-weight: 700;
                margin-bottom: 15px;
            }
            
            .welcome-visual-text {
                font-size: 1.1rem;
                opacity: 0.9;
                line-height: 1.6;
            }
            
            .welcome-stats {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 30px;
                margin-top: 40px;
                padding: 30px;
                background: white;
                border-radius: 16px;
                box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            }
            
            .welcome-stat {
                text-align: center;
            }
            
            .welcome-stat-number {
                font-size: 2rem;
                font-weight: 700;
                color: var(--red);
                margin-bottom: 5px;
            }
            
            .welcome-stat-label {
                font-size: 0.9rem;
                color: var(--textGray);
                font-weight: 500;
            }
            
            @media (max-width: 1024px) {
                .welcome-main {
                    flex-direction: column;
                    gap: 40px;
                }
                
                .welcome-visual {
                    max-width: 100%;
                }
            }
            
            @media (max-width: 768px) {
                .welcome-header {
                    flex-direction: column;
                    gap: 20px;
                    text-align: center;
                }
                
                .welcome-title {
                    font-size: 2.5rem;
                }
                
                .welcome-actions {
                    justify-content: center;
                }
                
                .welcome-stats {
                    grid-template-columns: 1fr;
                    gap: 20px;
                }
            }
        </style>
    </head>
    <body>
        <div class="welcome-container">
            <header class="welcome-header">
                <div class="welcome-logo">
                    <img src="{{ asset('images/header-logo-2.svg') }}" alt="ТЕХНОПОЛИС">
                    <span class="welcome-logo-text">ТЕХНОПОЛИС</span>
                </div>
                
                @if (Route::has('login'))
                    <nav class="welcome-nav">
                        @auth
                            <a href="{{ url('/home') }}" class="nav-login">
                                <span class="material-icons">dashboard</span>
                                Панель управления
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="nav-login">
                                <span class="material-icons">login</span>
                                Войти
                            </a>
                            
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="nav-register">
                                    <span class="material-icons">person_add</span>
                                    Регистрация
                                </a>
                            @endif
                        @endauth
                    </nav>
                @endif
            </header>
            
            <main class="welcome-main">
                <div class="welcome-content">
                    <h1 class="welcome-title">
                        Добро пожаловать в<br>
                        <span style="color: var(--red);">ТЕХНОПОЛИС</span>
                    </h1>
                    <p class="welcome-subtitle">
                        Современная HR-платформа для управления персоналом в экосистеме высоких технологий. 
                        Найдите работу мечты или талантливых специалистов для вашей компании.
                    </p>
                    
                    <ul class="welcome-features">
                        <li>
                            <div class="welcome-feature-icon">
                                <span class="material-icons">work</span>
                            </div>
                            <span class="welcome-feature-text">
                                Управление вакансиями и поиск талантов
                            </span>
                        </li>
                        <li>
                            <div class="welcome-feature-icon">
                                <span class="material-icons">school</span>
                            </div>
                            <span class="welcome-feature-text">
                                Организация стажировок для студентов
                            </span>
                        </li>
                        <li>
                            <div class="welcome-feature-icon">
                                <span class="material-icons">analytics</span>
                            </div>
                            <span class="welcome-feature-text">
                                Подробная аналитика и статистика
                            </span>
                        </li>
                    </ul>
                    
                    <div class="welcome-actions">
                        <a href="{{ route('vacancies.public') }}" class="welcome-btn welcome-btn-primary">
                            <span class="material-icons">search</span>
                            Найти работу
                        </a>
                        @guest
                            <a href="{{ route('register') }}" class="welcome-btn welcome-btn-secondary">
                                <span class="material-icons">person_add</span>
                                Присоединиться
                            </a>
                        @endguest
                    </div>
                </div>
                
                <div class="welcome-visual">
                    <div class="welcome-visual-bg">
                        <div class="welcome-visual-content">
                            <div class="welcome-visual-icon">
                                <span class="material-icons">domain</span>
                            </div>
                            <h2 class="welcome-visual-title">Инновационная экосистема</h2>
                            <p class="welcome-visual-text">
                                Присоединяйтесь к ведущим технологическим компаниям и талантливым специалистам 
                                в рамках ОЭЗ "Технополис Москва"
                            </p>
                        </div>
                    </div>
                    
                    <div class="welcome-stats">
                        <div class="welcome-stat">
                            <div class="welcome-stat-number">50+</div>
                            <div class="welcome-stat-label">Компаний</div>
                        </div>
                        <div class="welcome-stat">
                            <div class="welcome-stat-number">200+</div>
                            <div class="welcome-stat-label">Вакансий</div>
                        </div>
                        <div class="welcome-stat">
                            <div class="welcome-stat-number">1000+</div>
                            <div class="welcome-stat-label">Специалистов</div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </body>
</html>