<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
?>


<?php
require 'vendor/autoload.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Smart Study Path Generator</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="shortcut icon" href="logo.jpg" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* ===== CSS Variables ===== */
        :root {
            /* Color palette */
            --color-primary: #40739e;
            --color-primary-dark: #2f3640;
            --color-primary-light: #4a8bc2;
            --color-secondary: #e1b12c;
            --color-secondary-light: #f0c967;
            --color-text: #2f3640;
            --color-text-light: #718093;
            --color-bg: #f5f6fa;
            --color-white: #ffffff;
            --color-border: #dcdde1;
            --color-success: #44bd32;
            
            /* Spacing */
            --spacing-xs: 0.5rem;
            --spacing-sm: 0.75rem;
            --spacing-md: 1rem;
            --spacing-lg: 1.5rem;
            --spacing-xl: 2rem;
            --spacing-xxl: 3rem;
            
            /* Typography */
            --font-size-xs: 0.875rem;
            --font-size-sm: 1rem;
            --font-size-md: 1.125rem;
            --font-size-lg: 1.5rem;
            --font-size-xl: 2.625rem;
            --font-size-xxl: 3rem;
            
            /* Border radius */
            --radius-sm: 6px;
            --radius-md: 12px;
            --radius-lg: 16px;
            
            /* Shadows */
            --shadow-sm: 0 2px 4px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 8px 24px rgba(0, 0, 0, 0.12);
            
            /* Transitions */
            --transition-fast: 0.2s ease;
            --transition-normal: 0.3s ease;
            --transition-slow: 0.4s ease;
            
            /* Container */
            --container-max-width: 600px;
            --container-padding: 1.25rem;
        }
        
        /* ===== Reset & Base Styles ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
            color: var(--color-text);
            line-height: 1.6;
            min-height: 100vh;
        }
        
        a {
            text-decoration: none;
            color: inherit;
            transition: color var(--transition-fast);
        }
        
        /* ===== Navbar ===== */
        .navbar {
            background: linear-gradient(135deg, var(--color-primary-dark) 0%, #353b48 100%);
            padding: var(--spacing-md) var(--spacing-xl);
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: var(--shadow-md);
            backdrop-filter: blur(10px);
        }
        
        .navbar__left {
            display: flex;
            align-items: center;
            gap: var(--spacing-xl);
        }
        
        .navbar__link {
            color: var(--color-white);
            font-weight: 600;
            padding: var(--spacing-xs) var(--spacing-sm);
            border-radius: var(--radius-sm);
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: var(--spacing-xs);
            transition: all var(--transition-normal);
        }
        
        .navbar__link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 50%;
            transform: translateX(-50%) scaleX(0);
            width: 0;
            height: 3px;
            background: var(--color-secondary);
            border-radius: 2px;
            transition: transform var(--transition-normal);
        }
        
        .navbar__link:hover {
            color: var(--color-secondary-light);
            transform: translateY(-1px);
        }
        
        .navbar__link:hover::after {
            width: 80%;
            transform: translateX(-50%) scaleX(1);
        }
        
        .navbar__link.active {
            color: var(--color-secondary);
        }
        
        .navbar__link.active::after {
            width: 80%;
            transform: translateX(-50%) scaleX(1);
        }
        
        .navbar__right {
            display: flex;
            align-items: center;
            gap: var(--spacing-lg);
            margin-left: auto;
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            gap: var(--spacing-sm);
            padding: var(--spacing-xs) var(--spacing-md);
            background: rgba(255, 255, 255, 0.1);
            border-radius: var(--radius-lg);
            transition: background var(--transition-normal);
        }
        
        .user-profile:hover {
            background: rgba(255, 255, 255, 0.15);
        }
        
        .user-profile__icon {
            font-size: 1.25rem;
            color: var(--color-secondary);
        }
        
        .user-profile__name {
            font-weight: 600;
            color: var(--color-white);
        }
        
        .logout-btn {
            background: rgba(255, 255, 255, 0.15);
            color: var(--color-white);
            border: none;
            padding: var(--spacing-xs) var(--spacing-md);
            border-radius: var(--radius-lg);
            font-weight: 600;
            cursor: pointer;
            transition: all var(--transition-normal);
            display: inline-flex;
            align-items: center;
            gap: var(--spacing-xs);
        }
        
        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-1px);
        }
        
        /* ===== Main Container ===== */
        .container {
            max-width: var(--container-max-width);
            margin: 0 auto;
            padding: var(--spacing-xl) var(--container-padding);
            animation: fadeIn 0.6s ease-out;
        }
        
        /* ===== Header ===== */
        .header {
            text-align: center;
            margin-bottom: var(--spacing-xxl);
            padding: var(--spacing-lg);
            position: relative;
        }
        
        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, var(--color-primary), var(--color-secondary));
            border-radius: 2px;
        }
        
        .header__title {
            font-size: var(--font-size-xl);
            color: var(--color-text);
            margin-bottom: var(--spacing-md);
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -0.5px;
        }
        
        .header__subtitle {
            font-size: var(--font-size-lg);
            color: var(--color-primary);
            font-weight: 500;
            max-width: 500px;
            margin: 0 auto;
            opacity: 0.9;
        }
        
        /* ===== Form Card ===== */
        .form-card {
            background: var(--color-white);
            padding: var(--spacing-xl);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--color-border);
            transition: transform var(--transition-normal), box-shadow var(--transition-normal);
        }
        
        .form-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.15);
        }
        
        .form {
            display: flex;
            flex-direction: column;
            gap: var(--spacing-lg);
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
            gap: var(--spacing-xs);
        }
        
        .form-label {
            font-weight: 600;
            color: var(--color-text);
            display: flex;
            align-items: center;
            gap: var(--spacing-xs);
            font-size: var(--font-size-sm);
        }
        
        .form-label::before {
            content: '▶';
            font-size: 0.75rem;
            color: var(--color-primary);
        }
        
        .form-input,
        .form-file {
            padding: var(--spacing-md);
            border: 2px solid var(--color-border);
            border-radius: var(--radius-md);
            font-size: var(--font-size-md);
            transition: all var(--transition-fast);
            background: var(--color-bg);
        }
        
        .form-input:focus,
        .form-file:focus {
            outline: none;
            border-color: var(--color-primary);
            background: var(--color-white);
            box-shadow: 0 0 0 3px rgba(64, 115, 158, 0.1);
        }
        
        .form-input:hover,
        .form-file:hover {
            border-color: var(--color-primary-light);
        }
        
        .form-file {
            padding: calc(var(--spacing-md) - 2px);
            cursor: pointer;
        }
        
        .form-file::file-selector-button {
            background: var(--color-primary);
            color: var(--color-white);
            border: none;
            padding: var(--spacing-sm) var(--spacing-md);
            border-radius: var(--radius-sm);
            margin-right: var(--spacing-md);
            cursor: pointer;
            transition: background var(--transition-normal);
        }
        
        .form-file::file-selector-button:hover {
            background: var(--color-primary-dark);
        }
        
        .submit-btn {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-dark) 100%);
            color: var(--color-white);
            border: none;
            padding: var(--spacing-lg);
            border-radius: var(--radius-md);
            font-size: var(--font-size-md);
            font-weight: 600;
            cursor: pointer;
            transition: all var(--transition-normal);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: var(--spacing-sm);
            margin-top: var(--spacing-md);
            position: relative;
            overflow: hidden;
        }
        
        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.7s;
        }
        
        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(64, 115, 158, 0.3);
        }
        
        .submit-btn:hover::before {
            left: 100%;
        }
        
        .submit-btn:active {
            transform: translateY(-1px);
        }
        
        .submit-btn__icon {
            font-size: 1.25rem;
        }
        
        /* ===== Animations ===== */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* ===== Responsive Design ===== */
        @media (max-width: 768px) {
            :root {
                --font-size-xl: 2rem;
                --font-size-lg: 1.25rem;
                --container-padding: 1rem;
            }
            
            .navbar {
                padding: var(--spacing-sm) var(--spacing-md);
                flex-wrap: wrap;
                gap: var(--spacing-sm);
            }
            
            .navbar__left {
                gap: var(--spacing-md);
            }
            
            .navbar__right {
                gap: var(--spacing-md);
                margin-left: 0;
                width: 100%;
                justify-content: space-between;
            }
            
            .header {
                padding: var(--spacing-md) 0;
            }
            
            .form-card {
                padding: var(--spacing-lg);
            }
        }
        
        @media (max-width: 480px) {
            .navbar {
                flex-direction: column;
                align-items: stretch;
            }
            
            .navbar__left {
                justify-content: center;
                margin-bottom: var(--spacing-sm);
            }
            
            .navbar__right {
                flex-direction: column;
                gap: var(--spacing-sm);
            }
            
            .user-profile {
                justify-content: center;
            }
            
            .header__title {
                font-size: 1.75rem;
            }
            
            .header__subtitle {
                font-size: 1rem;
            }
            
            .form-input,
            .form-file {
                padding: var(--spacing-sm);
                font-size: var(--font-size-sm);
            }
        }
        
        /* ===== Accessibility ===== */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
            
            .form-card:hover {
                transform: none;
            }
            
            .submit-btn:hover {
                transform: none;
            }
        }
        
        :focus-visible {
            outline: 3px solid var(--color-secondary);
            outline-offset: 2px;
        }
        
        /* ===== Utility Classes (if needed later) ===== */
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }
    </style>
</head>
<body>
    <!-- Your HTML structure remains exactly the same -->
    <div class="navbar">
        <div class="navbar__left">
            <a href="index.php" class="navbar__link active">
                <i class="fas fa-home"></i>
                Home
            </a>
            <a href="view_plan.php" class="navbar__link">
                <i class="fas fa-calendar-alt"></i>
                Plans
            </a>
        </div>
        
        <div class="navbar__right">
            <div class="user-profile">
                <i class="fas fa-user-circle user-profile__icon"></i>
                <span class="user-profile__name"><?php echo htmlspecialchars($_SESSION['name']); ?></span>
            </div>
            
            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>
        </div>
    </div>

    <div class="container">
        <div class="header">
            <h1 class="header__title">Smart Study Path</h1>
            <p class="header__subtitle">Plan smarter, not harder. Turn your PDFs into a personal study guide!</p>
        </div>

        <div class="form-card">
            <form class="form" action="generate_plan.php" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label class="form-label">Upload Study PDF</label>
                    <input type="file" name="pdf" class="form-file" accept="application/pdf" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Subject</label>
                    <input type="text" name="subject" class="form-input" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Exam Date</label>
                    <input type="date" name="exam_date" class="form-input" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Available Hours per Day</label>
                    <input type="number" name="hours_per_day" class="form-input" min="1" required>
                </div>
                
                <button type="submit" class="submit-btn">
                    <i class="fas fa-rocket submit-btn__icon"></i>
                    Generate Study Plan
                </button>
            </form>
        </div>
    </div>
</body>
</html>