<?php
if (!$user) {
    header('Location: index.php?page=login');
    exit;
}

$month = $_GET['month'] ?? date('n');
$year = $_GET['year'] ?? date('Y');

// Valideer de maand en jaar
$month = max(1, min(12, (int)$month));
$year = max(2020, min(2030, (int)$year));

$firstDay = new DateTime("$year-$month-01");
$lastDay = new DateTime("$year-$month-" . $firstDay->format('t'));
$startDate = new DateTime($firstDay->format('Y-m-d'));
$startDate->modify('-' . ($startDate->format('N') - 1) . ' days'); // Naar maandag

$endDate = new DateTime($lastDay->format('Y-m-d'));
$endDate->modify('+' . (7 - $endDate->format('N')) . ' days'); // Naar zondag

// Haal de activiteiten voor deze maand op
$activities = Activity::getAll();
$monthActivities = [];
foreach ($activities as $activity) {
    $activityDate = new DateTime($activity->getDate());
    if ($activityDate >= $firstDay && $activityDate <= $lastDay) {
        $monthActivities[] = $activity;
    }
}

// Bepaal de vorige en volgende maand
$prevMonth = $month - 1;
$prevYear = $year;
if ($prevMonth < 1) {
    $prevMonth = 12;
    $prevYear--;
}

$nextMonth = $month + 1;
$nextYear = $year;
if ($nextMonth > 12) {
    $nextMonth = 1;
    $nextYear++;
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalender - Waar is dat feestje?</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .calendar {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .calendar-header {
            background: #2c3e50;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .calendar-nav {
            display: flex;
            gap: 10px;
        }
        
        .calendar-nav a {
            background: #34495e;
            color: white;
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        
        .calendar-nav a:hover {
            background: #4a5f7a;
        }
        
        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
        }
        
        .calendar-day-header {
            background: #ecf0f1;
            padding: 15px 5px;
            text-align: center;
            font-weight: bold;
            border-right: 1px solid #ddd;
        }
        
        .calendar-day-header:last-child {
            border-right: none;
        }
        
        .calendar-day {
            min-height: 100px;
            padding: 8px;
            border-right: 1px solid #ddd;
            border-bottom: 1px solid #ddd;
            position: relative;
        }
        
        .calendar-day:nth-child(7n) {
            border-right: none;
        }
        
        .calendar-day.other-month {
            background: #f8f9fa;
            color: #999;
        }
        
        .calendar-day.today {
            background: #e3f2fd;
        }
        
        .calendar-day-number {
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .calendar-activities {
            font-size: 0.8rem;
        }
        
        .calendar-activity {
            background: #3498db;
            color: white;
            padding: 2px 4px;
            margin-bottom: 2px;
            border-radius: 2px;
            text-decoration: none;
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        .calendar-activity.outdoor {
            background: #27ae60;
        }
        
        .calendar-activity.cancelled {
            background: #e74c3c;
        }
        
        .calendar-activity:hover {
            opacity: 0.8;
        }
        
        .activity-popup {
            position: absolute;
            background: white;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 100;
            max-width: 250px;
            display: none;
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <div class="logo">🎉 Waar is dat feestje?</div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php?page=activities">Activiteiten</a></li>
                <li><a href="index.php?page=calendar" class="btn btn-success">Kalender</a></li>
                <li><a href="index.php?page=create_activity">Nieuwe Activiteit</a></li>
                <li><a href="index.php?page=logout">Uitloggen</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <h1>Activiteitenkalender</h1>
        
        <div class="calendar">
            <div class="calendar-header">
                <div class="calendar-nav">
                    <a href="index.php?page=calendar&month=<?php echo $prevMonth; ?>&year=<?php echo $prevYear; ?>">← Vorige</a>
                    <a href="index.php?page=calendar&month=<?php echo date('n'); ?>&year=<?php echo date('Y'); ?>">Vandaag</a>
                    <a href="index.php?page=calendar&month=<?php echo $nextMonth; ?>&year=<?php echo $nextYear; ?>">Volgende →</a>
                </div>
                <h2><?php echo strftime('%B %Y', mktime(0, 0, 0, $month, 1, $year)); ?></h2>
                <div class="calendar-nav">
                    <a href="index.php?page=create_activity" class="btn btn-success">+ Nieuwe Activiteit</a>
                </div>
            </div>
            
            <div class="calendar-grid">
                <div class="calendar-day-header">Ma</div>
                <div class="calendar-day-header">Di</div>
                <div class="calendar-day-header">Wo</div>
                <div class="calendar-day-header">Do</div>
                <div class="calendar-day-header">Vr</div>
                <div class="calendar-day-header">Za</div>
                <div class="calendar-day-header">Zo</div>
                
                <?php
                $currentDate = clone $startDate;
                $today = new DateTime();
                
                while ($currentDate <= $endDate) {
                    $isCurrentMonth = $currentDate->format('n') == $month;
                    $isToday = $currentDate->format('Y-m-d') == $today->format('Y-m-d');
                    
                    echo '<div class="calendar-day' . 
                         ($isCurrentMonth ? '' : ' other-month') . 
                         ($isToday ? ' today' : '') . 
                         '">';
                    
                    echo '<div class="calendar-day-number">' . $currentDate->format('j') . '</div>';
                    
                    if ($isCurrentMonth) {
                        $dayActivities = array_filter($monthActivities, function($activity) use ($currentDate) {
                            return $activity->getDate() == $currentDate->format('Y-m-d');
                        });
                        
                        if (!empty($dayActivities)) {
                            echo '<div class="calendar-activities">';
                            foreach ($dayActivities as $activity) {
                                $class = 'calendar-activity';
                                if ($activity->getType() === 'outdoor') $class .= ' outdoor';
                                if ($activity->getStatus() === 'cancelled') $class .= ' cancelled';
                                
                                echo '<a href="index.php?page=activity_details&id=' . $activity->getId() . 
                                     '" class="' . $class . '" title="' . htmlspecialchars($activity->getTitle()) . '">' .
                                     htmlspecialchars($activity->getTitle()) . '</a>';
                            }
                            echo '</div>';
                        }
                    }
                    
                    echo '</div>';
                    $currentDate->modify('+1 day');
                }
                ?>
            </div>
        </div>
        
        <div class="card mt-20">
            <h3>Statistieken voor <?php echo strftime('%B %Y', mktime(0, 0, 0, $month, 1, $year)); ?></h3>
            <div class="grid">
                <div>
                    <strong>Totaal activiteiten:</strong> <?php echo count($monthActivities); ?>
                </div>
                <div>
                    <strong>Binnenactiviteiten:</strong> 
                    <?php echo count(array_filter($monthActivities, fn($a) => $a->getType() === 'indoor')); ?>
                </div>
                <div>
                    <strong>Buitenactiviteiten:</strong> 
                    <?php echo count(array_filter($monthActivities, fn($a) => $a->getType() === 'outdoor')); ?>
                </div>
                <div>
                    <strong>Geannuleerd:</strong> 
                    <?php echo count(array_filter($monthActivities, fn($a) => $a->getStatus() === 'cancelled')); ?>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
