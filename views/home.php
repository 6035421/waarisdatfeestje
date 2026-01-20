<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Waar is dat feestje?</title>
    <link rel="stylesheet" href="css/style.css">
    <script type="module" src="js/app.js"></script>
</head>
<body>
    <header>
        <nav>
            <div class="logo">🎉 Waar is dat feestje?</div>
            <ul class="nav-links">
                <?php if ($user): ?>
                    <li><a href="index.php?page=activities">Activiteiten</a></li>
                    <li><a href="index.php?page=calendar">Kalender</a></li>
                    <li><a href="index.php?page=notifications" class="btn">
                        Meldingen <?php 
                        $unreadCount = Notification::getUnreadCount($user->getId());
                        if ($unreadCount > 0): 
                        ?><span style="background: #e74c3c; color: white; padding: 2px 6px; border-radius: 10px; margin-left: 5px;"><?php echo $unreadCount; ?></span><?php 
                        endif; 
                        ?>
                    </a></li>
                    <li><a href="index.php?page=create_activity">Nieuwe Activiteit</a></li>
                    <li><a href="index.php?page=logout">Uitloggen</a></li>
                <?php else: ?>
                    <li><a href="index.php?page=login">Inloggen</a></li>
                    <li><a href="index.php?page=register">Registreren</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main class="container">
        <div class="text-center mb-20">
            <h1>Welkom bij Waar is dat feestje?</h1>
            <p>De centrale plek voor het plannen en beheren van bedrijfsactiviteiten</p>
        </div>

        <?php if ($user): ?>
            <div class="card">
                <h2>Welkom terug, <?php echo htmlspecialchars($user->getName()); ?>!</h2>
                <p>Wat wil je vandaag doen?</p>
                <div class="mt-20">
                    <a href="index.php?page=create_activity" class="btn btn-success">Nieuwe activiteit aanmaken</a>
                    <a href="index.php?page=activities" class="btn">Alle activiteiten bekijken</a>
                </div>
            </div>

            <div class="card">
                <h3>Komende Activiteiten</h3>
                <?php
                $activities = Activity::getUpcomingActivities();
                if (empty($activities)):
                ?>
                    <p>Geen komende activiteiten gevonden.</p>
                <?php else: ?>
                    <?php foreach ($activities as $activity): ?>
                        <div class="activity-card">
                            <h3><?php echo htmlspecialchars($activity->getTitle()); ?></h3>
                            <div class="activity-meta">
                                📅 <?php echo $activity->getFormattedDate(); ?><br>
                                📍 <?php echo htmlspecialchars($activity->getLocation()); ?><br>
                                🏷️ <?php echo $activity->getType() == 'outdoor' ? 'Buitenactiviteit' : 'Binnenactiviteit'; ?>
                            </div>
                            <p><?php echo htmlspecialchars($activity->getDescription()); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="card">
                <h2>Plan en beheer bedrijfsactiviteiten eenvoudig</h2>
                <p>Log in of registreer om toegang te krijgen tot alle functionaliteiten.</p>
                <div class="mt-20">
                    <a href="index.php?page=login" class="btn">Inloggen</a>
                    <a href="index.php?page=register" class="btn btn-success">Registreren</a>
                </div>
            </div>

            <div class="grid">
                <div class="card">
                    <h3>📅 Kalender</h3>
                    <p>Plan activiteiten met een duidelijke kalenderweergave en voorkom dubbele boekingen.</p>
                </div>
                <div class="card">
                    <h3>🌤️ Weerinfo</h3>
                    <p>Actuele weersinformatie voor buitenactiviteiten, direct gekoppeld aan je planning.</p>
                </div>
                <div class="card">
                    <h3>👥 Deelnemers</h3>
                    <p>Beheer deelnemerslijsten en nodig gasten uit die zich kunnen registreren.</p>
                </div>
                <div class="card">
                    <h3>🔔 Meldingen</h3>
                    <p>Ontvang notificaties bij wijzigingen in geplande activiteiten.</p>
                </div>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
