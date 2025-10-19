<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Technopolis HR Platform')</title>
    
    <!-- Material Design 3 CSS -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    
    <!-- Technopolis Custom CSS -->
    <link href="{{ asset('css/technopolis.css') }}" rel="stylesheet">
    
    <style>
        :root {
            /* Material Design 3 Color System - Enhanced */
            
            /* Primary Colors - Technopolis Red theme */
            --md-sys-color-primary: #D00E46;
            --md-sys-color-on-primary: #FFFFFF;
            --md-sys-color-primary-container: #FFE5EA;
            --md-sys-color-on-primary-container: #8B0000;
            
            /* Secondary Colors - Technopolis Brown theme */
            --md-sys-color-secondary: #8B4513;
            --md-sys-color-on-secondary: #FFFFFF;
            --md-sys-color-secondary-container: #F5E6D3;
            --md-sys-color-on-secondary-container: #5D2F0A;
            
            /* Tertiary Colors - Technopolis Dark theme */
            --md-sys-color-tertiary: #2C3E50;
            --md-sys-color-on-tertiary: #FFFFFF;
            --md-sys-color-tertiary-container: #E8F4F8;
            --md-sys-color-on-tertiary-container: #1A252F;
            
            /* Error Colors */
            --md-sys-color-error: #DC3545;
            --md-sys-color-on-error: #FFFFFF;
            --md-sys-color-error-container: #F8D7DA;
            --md-sys-color-on-error-container: #721C24;
            
            /* Success Colors */
            --md-sys-color-success: #28A745;
            --md-sys-color-on-success: #FFFFFF;
            --md-sys-color-success-container: #D4EDDA;
            --md-sys-color-on-success-container: #155724;
            
            /* Warning Colors */
            --md-sys-color-warning: #FFC107;
            --md-sys-color-on-warning: #212529;
            --md-sys-color-warning-container: #FFF3CD;
            --md-sys-color-on-warning-container: #856404;
            
            /* Info Colors */
            --md-sys-color-info: #17A2B8;
            --md-sys-color-on-info: #FFFFFF;
            --md-sys-color-info-container: #D1ECF1;
            --md-sys-color-on-info-container: #0C5460;
            
            /* Surface Colors - Light Theme */
            --md-sys-color-surface: #FFFFFF;
            --md-sys-color-on-surface: #212529;
            --md-sys-color-surface-variant: #F8F9FA;
            --md-sys-color-on-surface-variant: #6C757D;
            --md-sys-color-surface-container: #F8F9FA;
            --md-sys-color-surface-container-high: #E9ECEF;
            --md-sys-color-surface-container-highest: #DEE2E6;
            
            /* Outline Colors */
            --md-sys-color-outline: #ADB5BD;
            --md-sys-color-outline-variant: #DEE2E6;
            
            /* Background */
            --md-sys-color-background: #FFFFFF;
            --md-sys-color-on-background: #212529;
            
            /* Shadow & Scrim */
            --md-sys-color-shadow: #000000;
            --md-sys-color-scrim: #000000;
            
            /* Inverse Colors */
            --md-sys-color-inverse-surface: #343A40;
            --md-sys-color-inverse-on-surface: #F8F9FA;
            --md-sys-color-inverse-primary: #FFB3C1;
            
            /* Elevation */
            --md-sys-elevation-level0: none;
            --md-sys-elevation-level1: 0px 1px 3px 1px rgba(0, 0, 0, 0.15), 0px 1px 2px 0px rgba(0, 0, 0, 0.30);
            --md-sys-elevation-level2: 0px 2px 6px 2px rgba(0, 0, 0, 0.15), 0px 1px 2px 0px rgba(0, 0, 0, 0.30);
            --md-sys-elevation-level3: 0px 4px 8px 3px rgba(0, 0, 0, 0.15), 0px 1px 3px 0px rgba(0, 0, 0, 0.30);
            --md-sys-elevation-level4: 0px 6px 10px 4px rgba(0, 0, 0, 0.15), 0px 2px 4px 0px rgba(0, 0, 0, 0.30);
            --md-sys-elevation-level5: 0px 8px 12px 5px rgba(0, 0, 0, 0.15), 0px 3px 5px 0px rgba(0, 0, 0, 0.30);
            
            /* State Layers */
            --md-sys-state-hover: 0.08;
            --md-sys-state-focus: 0.12;
            --md-sys-state-pressed: 0.12;
            --md-sys-state-dragged: 0.16;
            
            /* Typography Scale */
            --md-sys-typescale-display-large-size: 57px;
            --md-sys-typescale-display-large-weight: 400;
            --md-sys-typescale-display-large-line-height: 64px;
            
            --md-sys-typescale-headline-large-size: 32px;
            --md-sys-typescale-headline-large-weight: 400;
            --md-sys-typescale-headline-large-line-height: 40px;
            
            --md-sys-typescale-title-large-size: 22px;
            --md-sys-typescale-title-large-weight: 400;
            --md-sys-typescale-title-large-line-height: 28px;
            
            --md-sys-typescale-body-large-size: 16px;
            --md-sys-typescale-body-large-weight: 400;
            --md-sys-typescale-body-large-line-height: 24px;
            
            --md-sys-typescale-label-large-size: 14px;
            --md-sys-typescale-label-large-weight: 500;
            --md-sys-typescale-label-large-line-height: 20px;
        }
        
        /* Dark Theme */
        @media (prefers-color-scheme: dark) {
            :root {
                /* Primary Colors - Dark */
                --md-sys-color-primary: #FFB3C1;
                --md-sys-color-on-primary: #8B0000;
                --md-sys-color-primary-container: #A0001A;
                --md-sys-color-on-primary-container: #FFE5EA;
                
                /* Secondary Colors - Dark */
                --md-sys-color-secondary: #D2B48C;
                --md-sys-color-on-secondary: #5D2F0A;
                --md-sys-color-secondary-container: #6B3E0A;
                --md-sys-color-on-secondary-container: #F5E6D3;
                
                /* Tertiary Colors - Dark */
                --md-sys-color-tertiary: #B0C4DE;
                --md-sys-color-on-tertiary: #1A252F;
                --md-sys-color-tertiary-container: #34495E;
                --md-sys-color-on-tertiary-container: #E8F4F8;
                
                /* Error Colors - Dark */
                --md-sys-color-error: #F5C6CB;
                --md-sys-color-on-error: #721C24;
                --md-sys-color-error-container: #A0001A;
                --md-sys-color-on-error-container: #F8D7DA;
                
                /* Success Colors - Dark */
                --md-sys-color-success: #C3E6CB;
                --md-sys-color-on-success: #155724;
                --md-sys-color-success-container: #1E7E34;
                --md-sys-color-on-success-container: #D4EDDA;
                
                /* Warning Colors - Dark */
                --md-sys-color-warning: #FFE69C;
                --md-sys-color-on-warning: #856404;
                --md-sys-color-warning-container: #E0A800;
                --md-sys-color-on-warning-container: #FFF3CD;
                
                /* Info Colors - Dark */
                --md-sys-color-info: #B8DAE0;
                --md-sys-color-on-info: #0C5460;
                --md-sys-color-info-container: #138496;
                --md-sys-color-on-info-container: #D1ECF1;
                
                /* Surface Colors - Dark */
                --md-sys-color-surface: #212529;
                --md-sys-color-on-surface: #F8F9FA;
                --md-sys-color-surface-variant: #343A40;
                --md-sys-color-on-surface-variant: #ADB5BD;
                --md-sys-color-surface-container: #343A40;
                --md-sys-color-surface-container-high: #495057;
                --md-sys-color-surface-container-highest: #6C757D;
                
                /* Outline Colors - Dark */
                --md-sys-color-outline: #6C757D;
                --md-sys-color-outline-variant: #495057;
                
                /* Background - Dark */
                --md-sys-color-background: #212529;
                --md-sys-color-on-background: #F8F9FA;
                
                /* Inverse Colors - Dark */
                --md-sys-color-inverse-surface: #F8F9FA;
                --md-sys-color-inverse-on-surface: #343A40;
                --md-sys-color-inverse-primary: #D00E46;
            }
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: white;
            color: var(--textColor);
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 16px;
        }

        /* Header - Technopolis Style */
        .header {
            background-color: white;
            color: var(--textColor);
            padding: 20px 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            border-bottom: 3px solid var(--red);
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .logo:hover {
            transform: scale(1.05);
        }

        .logo img {
            height: 50px;
            width: auto;
            max-width: 100%;
            object-fit: contain;
        }

        .nav {
            display: flex;
            gap: 5px;
            align-items: center;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 6px;
            color: var(--textColor);
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 14px;
            font-weight: 500;
            position: relative;
        }

        .nav-link:hover {
            background-color: var(--grayBg);
            color: var(--red);
        }

        .nav-link.active {
            background-color: var(--lightRose);
            color: var(--red);
            font-weight: 600;
        }

        .nav-link .material-icons {
            font-size: 20px;
        }

        .nav-link .badge {
            position: relative;
            z-index: 1;
        }

        /* Main Content */
        .main {
            min-height: calc(100vh - 80px);
            padding: 24px 0;
        }

        /* Cards - Material Design 3 */
        .card {
            background-color: var(--grayBg);
            border-radius: 16px;
            box-shadow: var(--md-sys-elevation-level1);
            padding: 24px;
            margin-bottom: 24px;
            transition: box-shadow 0.2s ease;
        }

        .card:hover {
            box-shadow: var(--md-sys-elevation-level2);
        }

        .card-header {
            margin-bottom: 16px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--md-sys-color-outline-variant);
        }

        .card-title {
            font-size: var(--md-sys-typescale-title-large-size);
            font-weight: var(--md-sys-typescale-title-large-weight);
            line-height: var(--md-sys-typescale-title-large-line-height);
            color: var(--textColor);
        }

        .card-subtitle {
            font-size: var(--md-sys-typescale-body-large-size);
            font-weight: var(--md-sys-typescale-body-large-weight);
            line-height: var(--md-sys-typescale-body-large-line-height);
            color: var(--textGray);
            margin-top: 4px;
        }

        .card-footer {
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid var(--md-sys-color-outline-variant);
        }

        /* Buttons - Material Design 3 */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 24px;
            border: none;
            border-radius: 20px;
            font-size: var(--md-sys-typescale-label-large-size);
            font-weight: var(--md-sys-typescale-label-large-weight);
            line-height: var(--md-sys-typescale-label-large-line-height);
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
            text-align: center;
            position: relative;
            overflow: hidden;
            min-height: 40px;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: currentColor;
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .btn:hover::before {
            opacity: var(--md-sys-state-hover);
        }

        .btn:active::before {
            opacity: var(--md-sys-state-pressed);
        }

        /* Filled Button */
        .btn-primary {
            background-color: var(--red);
            color: var(--md-sys-color-on-primary);
            box-shadow: var(--md-sys-elevation-level0);
        }

        .btn-primary:hover {
            box-shadow: var(--md-sys-elevation-level1);
        }

        /* Filled Tonal Button */
        .btn-secondary {
            background-color: var(--md-sys-color-secondary-container);
            color: var(--md-sys-color-on-secondary-container);
        }

        /* Outlined Button */
        .btn-outline {
            background-color: transparent;
            color: var(--red);
            border: 1px solid var(--lightGray);
        }

        /* Text Button */
        .btn-text {
            background-color: transparent;
            color: var(--red);
            padding: 10px 12px;
        }

        /* Success Button */
        .btn-success {
            background-color: var(--green);
            color: var(--md-sys-color-on-success);
        }

        /* Error Button */
        .btn-error {
            background-color: var(--red);
            color: var(--md-sys-color-on-error);
        }

        /* Warning Button */
        .btn-warning {
            background-color: var(--orange);
            color: var(--md-sys-color-on-warning);
        }

        /* Info Button */
        .btn-info {
            background-color: var(--blue);
            color: var(--md-sys-color-on-info);
        }

        /* Button Sizes */
        .btn-sm {
            padding: 8px 16px;
            font-size: 12px;
            min-height: 32px;
        }

        .btn-lg {
            padding: 14px 32px;
            font-size: 16px;
            min-height: 48px;
        }

        /* Forms - Material Design 3 */
        .form-group {
            margin-bottom: 24px;
            position: relative;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-size: var(--md-sys-typescale-label-large-size);
            font-weight: var(--md-sys-typescale-label-large-weight);
            line-height: var(--md-sys-typescale-label-large-line-height);
            color: var(--textColor);
        }

        .form-control {
            width: 100%;
            padding: 16px;
            border: 1px solid var(--lightGray);
            border-radius: 4px;
            font-size: var(--md-sys-typescale-body-large-size);
            font-weight: var(--md-sys-typescale-body-large-weight);
            line-height: var(--md-sys-typescale-body-large-line-height);
            background-color: white;
            color: var(--textColor);
            transition: all 0.2s ease;
            min-height: 56px;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--red);
            border-width: 2px;
            padding: 15px; /* Compensate for border width */
        }

        .form-control:invalid {
            border-color: var(--red);
        }

        .form-input {
            width: 100%;
            padding: 16px;
            border: 1px solid var(--lightGray);
            border-radius: 4px;
            font-size: var(--md-sys-typescale-body-large-size);
            font-weight: var(--md-sys-typescale-body-large-weight);
            line-height: var(--md-sys-typescale-body-large-line-height);
            background-color: white;
            color: var(--textColor);
            transition: all 0.2s ease;
            min-height: 56px;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--red);
            border-width: 2px;
            padding: 15px; /* Compensate for border width */
        }

        .form-input:invalid {
            border-color: var(--red);
        }

        .form-select {
            width: 100%;
            padding: 16px;
            border: 1px solid var(--lightGray);
            border-radius: 4px;
            font-size: var(--md-sys-typescale-body-large-size);
            font-weight: var(--md-sys-typescale-body-large-weight);
            line-height: var(--md-sys-typescale-body-large-line-height);
            background-color: white;
            color: var(--textColor);
            min-height: 56px;
            cursor: pointer;
        }

        .form-select:focus {
            outline: none;
            border-color: var(--red);
            border-width: 2px;
            padding: 15px; /* Compensate for border width */
        }

        .form-textarea {
            width: 100%;
            padding: 16px;
            border: 1px solid var(--lightGray);
            border-radius: 4px;
            font-size: var(--md-sys-typescale-body-large-size);
            font-weight: var(--md-sys-typescale-body-large-weight);
            line-height: var(--md-sys-typescale-body-large-line-height);
            background-color: white;
            color: var(--textColor);
            resize: vertical;
            min-height: 120px;
            font-family: inherit;
        }

        .form-textarea:focus {
            outline: none;
            border-color: var(--red);
            border-width: 2px;
            padding: 15px; /* Compensate for border width */
        }

        .form-textarea:invalid {
            border-color: var(--red);
        }

        /* Form validation */
        .form-error {
            color: var(--red);
            font-size: 12px;
            margin-top: 4px;
            display: block;
        }

        .form-help {
            color: var(--textGray);
            font-size: 12px;
            margin-top: 4px;
            display: block;
        }

        /* Tables - Material Design 3 */
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
            background-color: var(--grayBg);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--md-sys-elevation-level1);
        }

        .table th,
        .table td {
            padding: 16px;
            text-align: left;
            border-bottom: 1px solid var(--md-sys-color-outline-variant);
            font-size: var(--md-sys-typescale-body-large-size);
            font-weight: var(--md-sys-typescale-body-large-weight);
            line-height: var(--md-sys-typescale-body-large-line-height);
        }

        .table th {
            background-color: var(--md-sys-color-surface-container-high);
            font-weight: 500;
            color: var(--textColor);
            font-size: var(--md-sys-typescale-label-large-size);
            font-weight: var(--md-sys-typescale-label-large-weight);
            line-height: var(--md-sys-typescale-label-large-line-height);
        }

        .table tr:hover {
            background-color: var(--md-sys-color-surface-container-high);
        }

        .table tr:last-child td {
            border-bottom: none;
        }

        /* Status badges - Material Design 3 */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 12px;
            border-radius: 16px;
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            min-height: 24px;
            gap: 4px;
        }

        .badge-success {
            background-color: var(--md-sys-color-success-container);
            color: var(--md-sys-color-on-success-container);
        }

        .badge-warning {
            background-color: var(--md-sys-color-warning-container);
            color: var(--md-sys-color-on-warning-container);
        }

        .badge-error {
            background-color: var(--md-sys-color-error-container);
            color: var(--md-sys-color-on-error-container);
        }

        .badge-info {
            background-color: var(--md-sys-color-info-container);
            color: var(--md-sys-color-on-info-container);
        }

        .badge-primary {
            background-color: var(--md-sys-color-primary-container);
            color: var(--md-sys-color-on-primary-container);
        }

        .badge-secondary {
            background-color: var(--md-sys-color-secondary-container);
            color: var(--md-sys-color-on-secondary-container);
        }

        .badge-tertiary {
            background-color: var(--md-sys-color-tertiary-container);
            color: var(--md-sys-color-on-tertiary-container);
        }

        /* Alerts - Material Design 3 */
        .alert {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-size: var(--md-sys-typescale-body-large-size);
            font-weight: var(--md-sys-typescale-body-large-weight);
            line-height: var(--md-sys-typescale-body-large-line-height);
        }

        .alert-icon {
            flex-shrink: 0;
            font-size: 20px;
        }

        .alert-content {
            flex: 1;
        }

        .alert-title {
            font-size: var(--md-sys-typescale-title-large-size);
            font-weight: var(--md-sys-typescale-title-large-weight);
            line-height: var(--md-sys-typescale-title-large-line-height);
            margin-bottom: 4px;
        }

        .alert-success {
            background-color: var(--md-sys-color-success-container);
            color: var(--md-sys-color-on-success-container);
        }

        .alert-error {
            background-color: var(--md-sys-color-error-container);
            color: var(--md-sys-color-on-error-container);
        }

        .alert-warning {
            background-color: var(--md-sys-color-warning-container);
            color: var(--md-sys-color-on-warning-container);
        }

        .alert-info {
            background-color: var(--md-sys-color-info-container);
            color: var(--md-sys-color-on-info-container);
        }

        /* Chips - Material Design 3 */
        .chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 16px;
            border-radius: 16px;
            font-size: var(--md-sys-typescale-label-large-size);
            font-weight: var(--md-sys-typescale-label-large-weight);
            line-height: var(--md-sys-typescale-label-large-line-height);
            background-color: var(--md-sys-color-surface-container-high);
            color: var(--textColor);
            border: 1px solid var(--lightGray);
            cursor: pointer;
            transition: all 0.2s ease;
            min-height: 32px;
        }

        .chip:hover {
            background-color: var(--md-sys-color-surface-container-highest);
        }

        .chip-selected {
            background-color: var(--md-sys-color-secondary-container);
            color: var(--md-sys-color-on-secondary-container);
            border-color: var(--md-sys-color-secondary);
        }

        .chip-remove {
            background: none;
            border: none;
            color: inherit;
            cursor: pointer;
            padding: 0;
            margin-left: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            transition: background-color 0.2s ease;
        }

        .chip-remove:hover {
            background-color: rgba(0, 0, 0, 0.1);
        }

        /* Progress bars */
        .progress {
            width: 100%;
            height: 4px;
            background-color: var(--md-sys-color-surface-container-high);
            border-radius: 2px;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            background-color: var(--red);
            border-radius: 2px;
            transition: width 0.3s ease;
        }

        /* Dividers */
        .divider {
            height: 1px;
            background-color: var(--md-sys-color-outline-variant);
            margin: 16px 0;
        }

        .divider-vertical {
            width: 1px;
            background-color: var(--md-sys-color-outline-variant);
            margin: 0 16px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 16px;
            }

            .nav {
                flex-wrap: wrap;
                justify-content: center;
            }

            .container {
                padding: 0 8px;
            }

            .card {
                padding: 16px;
            }
        }

        /* Loading spinner */
        .spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid var(--lightGray);
            border-radius: 50%;
            border-top-color: var(--red);
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Utility classes - Material Design 3 */
        
        /* Text alignment */
        .text-left { text-align: left; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-justify { text-align: justify; }
        
        /* Typography */
        .text-display { 
            font-size: var(--md-sys-typescale-display-large-size);
            font-weight: var(--md-sys-typescale-display-large-weight);
            line-height: var(--md-sys-typescale-display-large-line-height);
        }
        .text-headline { 
            font-size: var(--md-sys-typescale-headline-large-size);
            font-weight: var(--md-sys-typescale-headline-large-weight);
            line-height: var(--md-sys-typescale-headline-large-line-height);
        }
        .text-title { 
            font-size: var(--md-sys-typescale-title-large-size);
            font-weight: var(--md-sys-typescale-title-large-weight);
            line-height: var(--md-sys-typescale-title-large-line-height);
        }
        .text-body { 
            font-size: var(--md-sys-typescale-body-large-size);
            font-weight: var(--md-sys-typescale-body-large-weight);
            line-height: var(--md-sys-typescale-body-large-line-height);
        }
        .text-label { 
            font-size: var(--md-sys-typescale-label-large-size);
            font-weight: var(--md-sys-typescale-label-large-weight);
            line-height: var(--md-sys-typescale-label-large-line-height);
        }
        
        /* Margins */
        .m-0 { margin: 0; }
        .m-1 { margin: 8px; }
        .m-2 { margin: 16px; }
        .m-3 { margin: 24px; }
        .m-4 { margin: 32px; }
        .mx-auto { margin-left: auto; margin-right: auto; }
        
        .mb-0 { margin-bottom: 0; }
        .mb-1 { margin-bottom: 8px; }
        .mb-2 { margin-bottom: 16px; }
        .mb-3 { margin-bottom: 24px; }
        .mb-4 { margin-bottom: 32px; }
        
        .mt-0 { margin-top: 0; }
        .mt-1 { margin-top: 8px; }
        .mt-2 { margin-top: 16px; }
        .mt-3 { margin-top: 24px; }
        .mt-4 { margin-top: 32px; }
        
        .ml-0 { margin-left: 0; }
        .ml-1 { margin-left: 8px; }
        .ml-2 { margin-left: 16px; }
        .ml-3 { margin-left: 24px; }
        
        .mr-0 { margin-right: 0; }
        .mr-1 { margin-right: 8px; }
        .mr-2 { margin-right: 16px; }
        .mr-3 { margin-right: 24px; }
        
        /* Padding */
        .p-0 { padding: 0; }
        .p-1 { padding: 8px; }
        .p-2 { padding: 16px; }
        .p-3 { padding: 24px; }
        .p-4 { padding: 32px; }
        
        .px-1 { padding-left: 8px; padding-right: 8px; }
        .px-2 { padding-left: 16px; padding-right: 16px; }
        .px-3 { padding-left: 24px; padding-right: 24px; }
        
        .py-1 { padding-top: 8px; padding-bottom: 8px; }
        .py-2 { padding-top: 16px; padding-bottom: 16px; }
        .py-3 { padding-top: 24px; padding-bottom: 24px; }
        
        /* Display */
        .d-none { display: none; }
        .d-block { display: block; }
        .d-inline { display: inline; }
        .d-inline-block { display: inline-block; }
        .d-flex { display: flex; }
        .d-grid { display: grid; }
        
        /* Flexbox */
        .flex-column { flex-direction: column; }
        .flex-row { flex-direction: row; }
        .flex-wrap { flex-wrap: wrap; }
        .flex-nowrap { flex-wrap: nowrap; }
        
        .justify-start { justify-content: flex-start; }
        .justify-center { justify-content: center; }
        .justify-end { justify-content: flex-end; }
        .justify-between { justify-content: space-between; }
        .justify-around { justify-content: space-around; }
        
        .align-start { align-items: flex-start; }
        .align-center { align-items: center; }
        .align-end { align-items: flex-end; }
        .align-stretch { align-items: stretch; }
        
        /* Gaps */
        .gap-0 { gap: 0; }
        .gap-1 { gap: 8px; }
        .gap-2 { gap: 16px; }
        .gap-3 { gap: 24px; }
        .gap-4 { gap: 32px; }
        
        /* Colors */
        .text-primary { color: var(--red); }
        .text-secondary { color: var(--md-sys-color-secondary); }
        .text-tertiary { color: var(--md-sys-color-tertiary); }
        .text-success { color: var(--green); }
        .text-warning { color: var(--orange); }
        .text-error { color: var(--red); }
        .text-info { color: var(--blue); }
        .text-muted { color: var(--textGray); }
        
        /* Background colors */
        .bg-primary { background-color: var(--red); }
        .bg-secondary { background-color: var(--md-sys-color-secondary); }
        .bg-tertiary { background-color: var(--md-sys-color-tertiary); }
        .bg-success { background-color: var(--green); }
        .bg-warning { background-color: var(--orange); }
        .bg-error { background-color: var(--red); }
        .bg-info { background-color: var(--blue); }
        .bg-surface { background-color: white; }
        .bg-surface-container { background-color: var(--grayBg); }
        
        /* Width and height */
        .w-100 { width: 100%; }
        .h-100 { height: 100%; }
        .mw-100 { max-width: 100%; }
        .mh-100 { max-height: 100%; }
        
        /* Border radius */
        .rounded { border-radius: 4px; }
        .rounded-sm { border-radius: 8px; }
        .rounded-md { border-radius: 12px; }
        .rounded-lg { border-radius: 16px; }
        .rounded-xl { border-radius: 20px; }
        .rounded-full { border-radius: 50%; }
        
        /* Shadows */
        .shadow-0 { box-shadow: var(--md-sys-elevation-level0); }
        .shadow-1 { box-shadow: var(--md-sys-elevation-level1); }
        .shadow-2 { box-shadow: var(--md-sys-elevation-level2); }
        .shadow-3 { box-shadow: var(--md-sys-elevation-level3); }
        .shadow-4 { box-shadow: var(--md-sys-elevation-level4); }
        .shadow-5 { box-shadow: var(--md-sys-elevation-level5); }
    </style>
    
    @auth
    <script>
        // Обновление счетчика непрочитанных сообщений
        function updateUnreadCount() {
            fetch('{{ route("messages.unread-count") }}')
                .then(response => response.json())
                .then(data => {
                    const badge = document.getElementById('unread-count');
                    if (data.count > 0) {
                        badge.textContent = data.count;
                        badge.style.display = 'inline';
                    } else {
                        badge.style.display = 'none';
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        // Обновляем счетчик при загрузке страницы
        document.addEventListener('DOMContentLoaded', updateUnreadCount);
        
        // Обновляем счетчик каждые 30 секунд
        setInterval(updateUnreadCount, 30000);
    </script>
    @endauth
    
    @stack('styles')
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <a href="{{ route('home') }}" class="logo">
                    <img src="{{ asset('images/header-logo-2.svg') }}" alt="ТЕХНОПОЛИС" style="height: 50px; width: auto;">
                </a>
                
                <nav class="nav">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                                <span class="material-icons">admin_panel_settings</span>
                                Админ-панель
                            </a>
                        @elseif(auth()->user()->isHr())
                            <a href="{{ route('hr.dashboard') }}" class="nav-link {{ request()->routeIs('hr.*') ? 'active' : '' }}">
                                <span class="material-icons">business</span>
                                HR-панель
                            </a>
                        @elseif(auth()->user()->isUniversity())
                            <a href="{{ route('university.dashboard') }}" class="nav-link {{ request()->routeIs('university.*') ? 'active' : '' }}">
                                <span class="material-icons">school</span>
                                ВУЗ-панель
                            </a>
                        @elseif(auth()->user()->isApplicant())
                            <a href="{{ route('applicant.dashboard') }}" class="nav-link {{ request()->routeIs('applicant.*') ? 'active' : '' }}">
                                <span class="material-icons">person</span>
                                Мои заявки
                            </a>
                        @endif
                        
                        <a href="{{ route('vacancies.public') }}" class="nav-link {{ request()->routeIs('vacancies.*') ? 'active' : '' }}">
                            <span class="material-icons">work</span>
                            Вакансии
                        </a>
                        
                        @if(auth()->user()->isHr() || auth()->user()->isUniversity())
                            <a href="{{ route('messages.index') }}" class="nav-link {{ request()->routeIs('messages.*') ? 'active' : '' }}">
                                <span class="material-icons">mail</span>
                                Сообщения
                                <span id="unread-count" class="badge badge-error" style="display: none;"></span>
                            </a>
                        @endif
                        
                        <div class="d-flex align-center gap-1" style="padding: 0 12px; color: var(--textGray); font-size: 14px;">
                            <span class="material-icons" style="font-size: 20px;">person</span>
                            <span>{{ auth()->user()->name }}</span>
                        </div>
                        
                        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-outline" style="color: var(--textColor); border-color: var(--lightGray); background: transparent;">
                                <span class="material-icons" style="font-size: 20px;">logout</span>
                                Выйти
                            </button>
                        </form>
                    @else
                        <a href="{{ route('vacancies.public') }}" class="nav-link {{ request()->routeIs('vacancies.public') ? 'active' : '' }}">
                            <span class="material-icons">work</span>
                            Вакансии
                        </a>
                        <a href="{{ route('login') }}" class="nav-link">
                            <span class="material-icons">login</span>
                            Войти
                        </a>
                        <a href="{{ route('register') }}" class="nav-link">
                            <span class="material-icons">person_add</span>
                            Регистрация
                        </a>
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    <main class="main">
        <div class="container">
            @if(session('impersonation'))
                <div class="alert alert-warning" style="background-color: #fff3cd; border: 1px solid #ffeaa7; color: #856404;">
                    <span class="alert-icon material-icons">admin_panel_settings</span>
                    <div class="alert-content">
                        <div class="alert-title">Режим impersonation активен</div>
                        <div>Вы работаете от имени: <strong>{{ session('impersonation.impersonated_user') }}</strong> ({{ session('impersonation.impersonated_company') }})</div>
                        <div style="margin-top: 8px;">
                            <form method="POST" action="{{ route('admin.stop-impersonation') }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm" style="background-color: #dc3545; color: white; padding: 4px 12px; font-size: 12px;">
                                    <span class="material-icons" style="font-size: 16px;">exit_to_app</span>
                                    Выйти из режима
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    <span class="alert-icon material-icons">check_circle</span>
                    <div class="alert-content">{{ session('success') }}</div>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    <span class="alert-icon material-icons">error</span>
                    <div class="alert-content">{{ session('error') }}</div>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning">
                    <span class="alert-icon material-icons">warning</span>
                    <div class="alert-content">{{ session('warning') }}</div>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info">
                    <span class="alert-icon material-icons">info</span>
                    <div class="alert-content">{{ session('info') }}</div>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    @stack('scripts')
</body>
</html>
