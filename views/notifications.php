<?php
if (!$user) {
    header('Location: index.php?page=login');
    exit;
}

// Haal de meldingen op voor de ingelogde user
$notifications = Notification::getUserNotifications($user->getId());
$unreadCount = Notification::getUnreadCount($user->getId());

// Handel het markeer als gelezen
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_read'])) {
    $notificationId = $_POST['notification_id'] ?? 0;
    Notification::markAsRead($notificationId, $user->getId());
    header('Location: index.php?page=notifications');
    exit;
}

// Handel het markeer alle als gelezen
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_all_read'])) {
    Notification::markAllAsRead($user->getId());
    header('Location: index.php?page=notifications');
    exit;
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meldingen - Waar is dat feestje?</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">🎉 Waar is dat feestje?</div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php?page=activities">Activiteiten</a></li>
                <li><a href="index.php?page=calendar">Kalender</a></li>
                <li><a href="index.php?page=notifications" class="btn">
                    Meldingen <?php if ($unreadCount > 0): ?><span style="background: #e74c3c; color: white; padding: 2px 6px; border-radius: 10px; margin-left: 5px;"><?php echo $unreadCount; ?></span><?php endif; ?>
                </a></li>
                <li><a href="index.php?page=logout">Uitloggen</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <h1>Meldingen</h1>
        
        <?php if ($unreadCount > 0): ?>
            <div class="card">
                <form method="POST" style="display: inline;">
                    <button type="submit" name="mark_all_read" class="btn btn-success">Markeer alle als gelezen</button>
                </form>
            </div>
        <?php endif; ?>

        <?php if (empty($notifications)): ?>
            <div class="card">
                <p>Geen meldingen gevonden.</p>
            </div>
        <?php else: ?>
            <?php foreach ($notifications as $notification): ?>
                <div class="activity-card" style="<?php echo $notification['is_read'] ? 'opacity: 0.7;' : ''; ?>">
                    <div style="display: flex; justify-content: space-between; align-items: start;">
                        <div style="flex: 1;">
                            <div style="font-weight: bold; margin-bottom: 5px;">
                                <?php 
                                $typeIcon = '';
                                switch($notification['type']) {
                                    case 'activity_created': $typeIcon = '🆕'; break;
                                    case 'activity_updated': $typeIcon = '✏️'; break;
                                    case 'activity_cancelled': $typeIcon = '❌'; break;
                                    case 'invitation': $typeIcon = '📧'; break;
                                    default: $typeIcon = '📢'; break;
                                }
                                echo $typeIcon . ' ' . htmlspecialchars($notification['message']);
                                ?>
                            </div>
                            
                            <?php if ($notification['activity_title']): ?>
                                <div style="color: #666; font-size: 0.9rem; margin-bottom: 5px;">
                                    Activiteit: <?php echo htmlspecialchars($notification['activity_title']); ?>
                                </div>
                            <?php endif; ?>
                            
                            <div style="color: #999; font-size: 0.8rem;">
                                <?php 
                                $date = new DateTime($notification['created_at']);
                                echo $date->format('d-m-Y H:i');
                                ?>
                            </div>
                        </div>
                        
                        <div style="margin-left: 15px;">
                            <?php if (!$notification['is_read']): ?>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="notification_id" value="<?php echo $notification['id']; ?>">
                                    <button type="submit" name="mark_read" class="btn" style="padding: 5px 10px; font-size: 0.8rem;">Markeer als gelezen</button>
                                </form>
                            <?php else: ?>
                                <span style="color: #27ae60; font-size: 0.8rem;">✓ Gelezen</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <?php if ($notification['activity_id']): ?>
                        <div style="margin-top: 10px;">
                            <a href="index.php?page=activity_details&id=<?php echo $notification['activity_id']; ?>" class="btn" style="padding: 5px 10px; font-size: 0.8rem;">Bekijk activiteit</a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>
</body>
</html>
