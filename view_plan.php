<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get all plan files
$planFiles = glob("plans/*_plan.txt");

// If a specific plan is selected
$selectedPlanFile = isset($_GET['plan']) ? $_GET['plan'] : null;

$subject = $daysToShow = $hoursPerDay = null;
$dayCards = [];

if ($selectedPlanFile && file_exists($selectedPlanFile)) {
    $planContent = file_get_contents($selectedPlanFile);

    // Extract subject and days/hours
    preg_match('/<h2>Study Plan for: (.+)<\/h2>/', $planContent, $titleMatches);
    $subject = $titleMatches[1] ?? 'N/A';

    preg_match('/Days Until Exam: (\d+)/', $planContent, $daysMatches);
    $daysToShow = $daysMatches[1] ?? 'N/A';

    preg_match('/Hours per day: (\d+)/', $planContent, $hoursMatches);
    $hoursPerDay = $hoursMatches[1] ?? 'N/A';

    // Extract only day cards (HTML <div class="day-card">)
    preg_match_all('/<div class="day-card">.*?<\/div>\s*<\/div>/s', $planContent, $dayMatches);
    $dayCards = $dayMatches[0];
}

// Determine current page for navbar highlight
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Study Plan</title>
    <link rel="shortcut icon" href="logo.jpg" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* ===== CSS Variables (Consistent with index.php) ===== */
        :root {
            /* Color palette */
            --color-primary: #40739e;
            --color-primary-dark: #2f3640;
            --color-primary-light: #4a8bc2;
            --color-secondary: #e1b12c;
            --color-secondary-light: #f0c967;
            --color-success: #44bd32;
            --color-warning: #e67e22;
            --color-danger: #e84118;
            --color-success-light: #d4f8d4;
            --color-warning-light: #ffe9cc;
            --color-danger-light: #ffd6d6;
            --color-text: #2f3640;
            --color-text-light: #718093;
            --color-bg: #f5f6fa;
            --color-white: #ffffff;
            --color-border: #dcdde1;
            --color-card-bg: #ffffff;
            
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
            --font-size-xl: 2rem;
            --font-size-xxl: 2.5rem;
            
            /* Border radius */
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            
            /* Shadows */
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.08);
            --shadow-md: 0 4px 16px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 8px 32px rgba(0, 0, 0, 0.12);
            
            /* Transitions */
            --transition-fast: 0.2s ease;
            --transition-normal: 0.3s ease;
            --transition-slow: 0.4s ease;
            
            /* Layout */
            --container-max-width: 1200px;
            --container-padding: 1.25rem;
        }
        
        /* ===== Base Styles ===== */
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
        
        /* ===== Navigation ===== */
        .navbar {
            background: linear-gradient(135deg, var(--color-primary-dark) 0%, #353b48 100%);
            padding: var(--spacing-md) var(--spacing-xl);
            display: flex;
            align-items: center;
            justify-content: flex-start;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: var(--shadow-md);
            backdrop-filter: blur(10px);
        }
        
        .nav-link {
            color: var(--color-white);
            font-weight: 600;
            margin: 0 var(--spacing-lg);
            padding: var(--spacing-xs) 0;
            position: relative;
            transition: all var(--transition-normal);
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: var(--color-secondary);
            border-radius: 2px;
            transition: width var(--transition-normal);
        }
        
        .nav-link:hover {
            color: var(--color-secondary-light);
        }
        
        .nav-link:hover::after {
            width: 100%;
        }
        
        .nav-link.active {
            color: var(--color-secondary);
        }
        
        .nav-link.active::after {
            width: 100%;
        }
        
        /* ===== Main Container ===== */
        .container {
            max-width: var(--container-max-width);
            margin: 0 auto;
            padding: var(--spacing-xl) var(--container-padding);
            animation: fadeIn 0.6s ease-out;
        }
        
        /* ===== Header ===== */
        .main-header {
            text-align: center;
            margin-bottom: var(--spacing-xxl);
            padding: var(--spacing-lg);
        }
        
        .main-title {
            font-size: var(--font-size-xxl);
            color: var(--color-text);
            margin-bottom: var(--spacing-sm);
            font-weight: 800;
            background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* ===== Plans List View ===== */
        .section-title {
            font-size: var(--font-size-xl);
            color: var(--color-primary-dark);
            margin-bottom: var(--spacing-lg);
            padding-bottom: var(--spacing-sm);
            border-bottom: 3px solid var(--color-border);
            font-weight: 700;
        }
        
        .plans-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: var(--spacing-lg);
            margin-bottom: var(--spacing-xxl);
        }
        
        /* ===== Plan Cards - Uniform Blue Gradient ===== */
        .plan-card {
            background: linear-gradient(135deg, #e8f4ff 0%, #f8fbff 100%);
            border-radius: var(--radius-lg);
            padding: var(--spacing-lg);
            box-shadow: var(--shadow-md);
            transition: all var(--transition-normal);
            border: 1px solid rgba(64, 115, 158, 0.15);
            position: relative;
            overflow: hidden;
            animation: slideIn 0.5s ease-out;
        }
        
        .plan-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 6px;
            height: 100%;
            background: linear-gradient(to bottom, var(--color-primary), var(--color-primary-light));
            transition: width var(--transition-normal);
        }
        
        .plan-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
            border-color: rgba(64, 115, 158, 0.3);
        }
        
        .plan-card:hover::before {
            width: 10px;
        }
        
        .plan-title {
            font-size: var(--font-size-lg);
            color: var(--color-primary-dark);
            margin-bottom: var(--spacing-sm);
            font-weight: 700;
            line-height: 1.3;
        }
        
        .plan-title a {
            color: var(--color-primary-dark);
            text-decoration: none;
        }
        
        .plan-title a:hover {
            color: var(--color-primary);
            text-decoration: underline;
        }
        
        .plan-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: var(--spacing-md);
            padding-top: var(--spacing-sm);
            border-top: 1px solid rgba(64, 115, 158, 0.1);
        }
        
        /* ===== Days Badge - Blue Theme ===== */
        .days-badge {
            padding: var(--spacing-xs) var(--spacing-sm);
            border-radius: 20px;
            font-size: var(--font-size-xs);
            font-weight: 600;
            color: var(--color-white);
            min-width: 80px;
            text-align: center;
            background: linear-gradient(135deg, var(--color-primary), var(--color-primary-light));
            box-shadow: 0 2px 4px rgba(64, 115, 158, 0.2);
        }
        
        /* ===== Plan Detail View ===== */
        .summary-card {
            background: linear-gradient(135deg, var(--color-white), #f8f9fa);
            border-radius: var(--radius-lg);
            padding: var(--spacing-xl);
            margin-bottom: var(--spacing-xxl);
            box-shadow: var(--shadow-lg);
            border-left: 8px solid var(--color-primary);
            position: relative;
            overflow: hidden;
        }
        
        .summary-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(225, 177, 44, 0.1) 0%, transparent 70%);
            border-radius: 50%;
        }
        
        .subject-title {
            font-size: var(--font-size-xl);
            color: var(--color-primary-dark);
            margin-bottom: var(--spacing-md);
            font-weight: 800;
            position: relative;
            display: inline-block;
        }
        
        .subject-title::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 60px;
            height: 4px;
            background: var(--color-secondary);
            border-radius: 2px;
        }
        
        .plan-stats {
            display: flex;
            gap: var(--spacing-xl);
            margin-top: var(--spacing-lg);
            flex-wrap: wrap;
        }
        
        .stat-item {
            display: flex;
            align-items: center;
            gap: var(--spacing-sm);
            padding: var(--spacing-sm) var(--spacing-md);
            background: rgba(64, 115, 158, 0.1);
            border-radius: var(--radius-md);
            font-weight: 600;
        }
        
        .stat-icon {
            color: var(--color-primary);
            font-size: 1.25rem;
        }
        
        /* ===== Calendar Grid ===== */
        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: var(--spacing-lg);
        }
        
        /* ===== Day Cards - Uniform Blue Gradient ===== */
        .day-card {
            background: linear-gradient(135deg, #f0f8ff 0%, #ffffff 100%);
            border-radius: var(--radius-lg);
            padding: var(--spacing-lg);
            box-shadow: var(--shadow-md);
            transition: all var(--transition-normal);
            min-height: 200px;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(64, 115, 158, 0.15);
        }
        
        .day-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(to right, var(--color-primary), var(--color-primary-light));
            transition: height var(--transition-normal);
        }
        
        .day-card:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: var(--shadow-lg);
            border-color: rgba(64, 115, 158, 0.3);
        }
        
        .day-card:hover::before {
            height: 6px;
        }
        
        .day-header {
            font-size: var(--font-size-lg);
            font-weight: 700;
            color: var(--color-primary-dark);
            margin-bottom: var(--spacing-md);
            padding-bottom: var(--spacing-xs);
            border-bottom: 2px solid rgba(64, 115, 158, 0.2);
            display: flex;
            align-items: center;
            gap: var(--spacing-sm);
        }
        
        .day-icon {
            color: var(--color-primary);
            font-size: 1.25rem;
        }
        
        .day-content {
            flex-grow: 1;
        }
        
        .task-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .task-item {
            display: flex;
            align-items: flex-start;
            gap: var(--spacing-sm);
            margin-bottom: var(--spacing-sm);
            padding: var(--spacing-xs);
            border-radius: var(--radius-sm);
            background: rgba(255, 255, 255, 0.7);
            transition: background var(--transition-fast);
        }
        
        .task-item:hover {
            background: rgba(255, 255, 255, 0.9);
        }
        
        .task-bullet {
            color: var(--color-secondary);
            font-size: 0.875rem;
            margin-top: 2px;
            flex-shrink: 0;
        }
        
        .task-text {
            flex-grow: 1;
            font-size: var(--font-size-sm);
            line-height: 1.5;
        }
        
        /* ===== Empty State ===== */
        .empty-state {
            text-align: center;
            padding: var(--spacing-xxl);
            background: var(--color-white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
        }
        
        .empty-icon {
            font-size: 4rem;
            color: var(--color-border);
            margin-bottom: var(--spacing-lg);
        }
        
        .empty-text {
            color: var(--color-text-light);
            font-size: var(--font-size-lg);
            margin-bottom: var(--spacing-lg);
        }
        
        .empty-action {
            display: inline-block;
            padding: var(--spacing-sm) var(--spacing-lg);
            background: var(--color-primary);
            color: var(--color-white);
            border-radius: var(--radius-md);
            font-weight: 600;
            transition: all var(--transition-normal);
        }
        
        .empty-action:hover {
            background: var(--color-primary-dark);
            transform: translateY(-2px);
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
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        /* ===== Responsive Design ===== */
        @media (max-width: 1024px) {
            .calendar-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .plans-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 768px) {
            :root {
                --container-padding: 1rem;
                --spacing-xl: 1.5rem;
                --spacing-xxl: 2rem;
            }
            
            .navbar {
                padding: var(--spacing-sm) var(--spacing-md);
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .nav-link {
                margin: 0 var(--spacing-sm);
            }
            
            .main-title {
                font-size: var(--font-size-xl);
            }
            
            .plan-stats {
                flex-direction: column;
                gap: var(--spacing-md);
            }
            
            .calendar-grid {
                grid-template-columns: 1fr;
            }
            
            .plans-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 480px) {
            .navbar {
                flex-direction: column;
                gap: var(--spacing-sm);
            }
            
            .nav-link {
                margin: 0;
                text-align: center;
                width: 100%;
            }
            
            .section-title {
                font-size: var(--font-size-lg);
            }
            
            .summary-card {
                padding: var(--spacing-lg);
            }
            
            .subject-title {
                font-size: var(--font-size-lg);
            }
            
            .day-header {
                font-size: var(--font-size-md);
            }
        }
        
        /* ===== Accessibility ===== */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
            
            .plan-card:hover,
            .day-card:hover {
                transform: none;
            }
        }
        
        :focus-visible {
            outline: 3px solid var(--color-secondary);
            outline-offset: 3px;
            border-radius: var(--radius-sm);
        }
        
        /* ===== Back Button ===== */
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: var(--spacing-sm);
            color: var(--color-primary);
            font-weight: 600;
            margin-bottom: var(--spacing-xl);
            padding: var(--spacing-sm) var(--spacing-md);
            background: rgba(64, 115, 158, 0.1);
            border-radius: var(--radius-md);
            transition: all var(--transition-normal);
        }
        
        .back-link:hover {
            background: rgba(64, 115, 158, 0.2);
            transform: translateX(-4px);
        }
        
        .back-icon {
            font-size: 1.25rem;
        }
        
        /* ===== Remove color-specific styles ===== */
        .plan-card.green,
        .plan-card.orange,
        .plan-card.red {
            background: linear-gradient(135deg, #e8f4ff 0%, #f8fbff 100%);
        }
        
        .plan-card.green::before,
        .plan-card.orange::before,
        .plan-card.red::before {
            background: linear-gradient(to bottom, var(--color-primary), var(--color-primary-light));
        }
        
        .day-card.green,
        .day-card.orange,
        .day-card.red {
            background: linear-gradient(135deg, #f0f8ff 0%, #ffffff 100%);
            border-top: 4px solid var(--color-primary-light);
        }
        
        .days-badge.green,
        .days-badge.orange,
        .days-badge.red {
            background: linear-gradient(135deg, var(--color-primary), var(--color-primary-light));
        }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="index.php" class="nav-link <?= $currentPage == 'index.php' ? 'active' : '' ?>">
            <i class="fas fa-home"></i> Home
        </a>
        <a href="view_plan.php" class="nav-link <?= $currentPage == 'view_plan.php' ? 'active' : '' ?>">
            <i class="fas fa-calendar-alt"></i> Plans
        </a>
    </div>

    <div class="container">
        <div class="main-header">
            <h1 class="main-title">Smart Study Path</h1>
        </div>

        <?php if (!$selectedPlanFile): ?>
            <h2 class="section-title">Select a Study Plan</h2>
            <?php if (empty($planFiles)): ?>
                <div class="empty-state">
                    <div class="empty-icon">📚</div>
                    <p class="empty-text">No study plans found. Create your first plan!</p>
                    <a href="index.php" class="empty-action">
                        <i class="fas fa-plus"></i> Create Plan
                    </a>
                </div>
            <?php else: ?>
                <div class="plans-grid">
                    <?php foreach ($planFiles as $file): 
                        $content = file_get_contents($file);
                        preg_match('/<h2>Study Plan for: (.+)<\/h2>/', $content, $titleMatches);
                        $planTitle = $titleMatches[1] ?? basename($file);
                        preg_match('/Days Until Exam: (\d+)/', $content, $daysMatches);
                        $daysLeft = $daysMatches[1] ?? 100;
                    ?>
                        <div class="plan-card">
                            <h3 class="plan-title">
                                <a href="view_plan.php?plan=<?= urlencode($file) ?>"><?= htmlspecialchars($planTitle) ?></a>
                            </h3>
                            <div class="plan-meta">
                                <span class="days-badge">
                                    <i class="fas fa-calendar-days"></i> <?= $daysLeft ?> days
                                </span>
                                <i class="fas fa-arrow-right" style="color: var(--color-primary-light);"></i>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <a href="view_plan.php" class="back-link">
                <i class="fas fa-arrow-left back-icon"></i> Back to All Plans
            </a>
            
            <div class="summary-card">
                <h2 class="subject-title"><?= htmlspecialchars($subject) ?></h2>
                <div class="plan-stats">
                    <div class="stat-item">
                        <i class="fas fa-calendar-alt stat-icon"></i>
                        <span>Total Days: <?= htmlspecialchars($daysToShow) ?></span>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-clock stat-icon"></i>
                        <span>Hours per Day: <?= htmlspecialchars($hoursPerDay) ?></span>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-graduation-cap stat-icon"></i>
                        <span>Subject: <?= htmlspecialchars($subject) ?></span>
                    </div>
                </div>
            </div>

            <h3 class="section-title">Study Calendar</h3>
            <div class="calendar-grid">
                <?php
                foreach ($dayCards as $index => $cardHtml) {
                    // Add a small delay animation for each card
                    echo '<div style="animation-delay: ' . ($index * 0.1) . 's">' . $cardHtml . '</div>';
                }
                ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>