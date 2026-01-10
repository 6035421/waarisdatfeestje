<?php
if (!$user) {
    header('Location: index.php?page=login');
    exit;
}

$activityId = $_GET['id'] ?? 0;
$activity = Activity::findById($activityId);

if (!$activity) {
    header('Location: index.php?page=activities');
    exit;
}

// Check of we het weer voor de activiteit moeten ophalen
if ($activity->getType() === 'outdoor' && !$activity->getWeatherData()) {
    require_once 'services/WeatherService.php';
    $weatherService = new WeatherService();
    
    // Weer informatie ophalen voor de activiteit
    $weatherData = $weatherService->getWeatherForLocation($activity->getLocation(), $activity->getDate());
    
    // Als er geen weer informatie is gevonden, gebruik 'Amsterdam' als fallback
    if (!$weatherData) {
        $weatherData = $weatherService->getWeatherForLocation('Amsterdam', $activity->getDate());
    }
    
    // Als we het weer voor de activiteit hebben opgehaald, sla het op
    if ($weatherData) {
        $activity->setWeatherData($weatherData);
        $activity->save();
    }
}

$participants = $activity->getParticipants();
$organizer = $activity->getOrganizer();

// Handel gast uitnodiging
$inviteError = '';
$inviteSuccess = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['invite_guest'])) {
    $guestName = $_POST['guest_name'] ?? '';
    $guestEmail = $_POST['guest_email'] ?? '';
    
    if (empty($guestName) || empty($guestEmail)) {
        $inviteError = 'Naam en e-mailadres zijn verplicht';
    } elseif (!filter_var($guestEmail, FILTER_VALIDATE_EMAIL)) {
        $inviteError = 'Voer een geldig e-mailadres in';
    } else {
        if ($activity->addParticipant(null, $guestName, $guestEmail)) {
            $inviteSuccess = 'Gast succesvol uitgenodigd!';
        } else {
            $inviteError = 'Er is een fout opgetreden bij het uitnodigen van de gast.';
        }
    }
}

// Handel de status update van een deelname
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_participation'])) {
    $participantId = $_POST['participant_id'] ?? 0;
    $status = $_POST['status'] ?? 'invited';
    
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("UPDATE activity_participants SET status = ? WHERE id = ? AND activity_id = ?");
    $stmt->execute([$status, $participantId, $activity->getId()]);
    
    header("Location: index.php?page=activity_details&id=" . $activity->getId());
    exit;
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($activity->getTitle()); ?> - Waar is dat feestje?</title>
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
                <li><a href="index.php?page=logout">Uitloggen</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <div class="mb-20">
            <a href="index.php?page=activities" class="btn">← Terug naar activiteiten</a>
        </div>

        <div class="card">
            <h1><?php echo htmlspecialchars($activity->getTitle()); ?></h1>
            
            <div class="activity-meta">
                📅 <?php echo $activity->getFormattedDate(); ?> om <?php echo $activity->getFormattedTime(); ?><br>
                📍 <?php echo htmlspecialchars($activity->getLocation()); ?><br>
                🏷️ <?php echo $activity->getType() == 'outdoor' ? 'Buitenactiviteit' : 'Binnenactiviteit'; ?> | 
                Status: <strong>
                <?php 
                switch($activity->getStatus()) {
                    case 'planned': echo 'Gepland'; break;
                    case 'cancelled': echo 'Geannuleerd'; break;
                    case 'completed': echo 'Voltooid'; break;
                }
                ?>
                </strong>
            </div>

            <?php if ($activity->getDescription()): ?>
                <div class="mt-20">
                    <h3>Beschrijving</h3>
                    <p><?php echo nl2br(htmlspecialchars($activity->getDescription())); ?></p>
                </div>
            <?php endif; ?>

            <?php if ($activity->getType() === 'outdoor' && $activity->getWeatherData()): ?>
                <div class="weather-info mt-20">
                    <h3>🌤️ Weersvoorspelling</h3>
                    <?php 
                    $weather = $activity->getWeatherData();
                    if (isset($weather['temperature'])) {
                        echo '<div><strong>Temperatuur:</strong> ' . $weather['temperature'] . '°C';
                        if (isset($weather['feels_like'])) {
                            echo ' (gevoel als ' . $weather['feels_like'] . '°C)';
                        }
                        echo '</div>';
                    }
                    
                    if (isset($weather['condition'])) {
                        echo '<div><strong>Condities:</strong> ' . $weather['condition'] . '</div>';
                    }
                    
                    if (isset($weather['humidity'])) {
                        echo '<div><strong>Luchtvochtigheid:</strong> ' . $weather['humidity'] . '%</div>';
                    }
                    
                    if (isset($weather['wind_speed'])) {
                        echo '<div><strong>Wind:</strong> ' . $weather['wind_speed'] . ' km/h';
                        if (isset($weather['wind_direction'])) {
                            echo ' ' . $weather['wind_direction'];
                        }
                        echo '</div>';
                    }
                    
                    if (isset($weather['pressure'])) {
                        echo '<div><strong>Luchtdruk:</strong> ' . $weather['pressure'] . ' mb</div>';
                    }
                    
                    if (isset($weather['visibility'])) {
                        echo '<div><strong>Zichtbaarheid:</strong> ' . $weather['visibility'] . ' km</div>';
                    }
                    
                    if (isset($weather['uv_index'])) {
                        echo '<div><strong>UV Index:</strong> ' . $weather['uv_index'] . '</div>';
                    }
                    
                    if (isset($weather['location']['name'])) {
                        echo '<div><strong>Locatie:</strong> ' . $weather['location']['name'];
                        if (isset($weather['location']['region'])) {
                            echo ', ' . $weather['location']['region'];
                        }
                        if (isset($weather['location']['country'])) {
                            echo ' (' . $weather['location']['country'] . ')';
                        }
                        echo '</div>';
                    }
                    
                    if (isset($weather['location']['local_time'])) {
                        echo '<div><strong>Lokale tijd:</strong> ' . $weather['location']['local_time'] . '</div>';
                    }
                    ?>
                </div>
            <?php else: ?>
                <?php if ($activity->getType() === 'outdoor'): ?>
                    <div class="weather-info mt-20">
                        <h3>🌤️ Weersvoorspelling</h3>
                        <p>Weerinfo niet beschikbaar</p>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <div class="mt-20">
                <strong>Organisator:</strong> <?php echo htmlspecialchars($organizer->getName()); ?> (<?php echo htmlspecialchars($organizer->getEmail()); ?>)
            </div>

            <?php if ($activity->getOrganizerId() == $user->getId()): ?>
                <div class="mt-20">
                    <a href="index.php?page=edit_activity&id=<?php echo $activity->getId(); ?>" class="btn">Bewerken</a>
                    <button onclick="confirmDelete()" class="btn btn-danger">Verwijderen</button>
                </div>
            <?php endif; ?>
        </div>

        <div class="card">
            <h3>Deelnemers (<?php echo count($participants); ?>)</h3>
            
            <?php if ($activity->getOrganizerId() == $user->getId()): ?>
                <?php if ($inviteError): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($inviteError); ?></div>
                <?php endif; ?>
                
                <?php if ($inviteSuccess): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($inviteSuccess); ?></div>
                <?php endif; ?>

                <div class="mb-20">
                    <h4>Gast uitnodigen</h4>
                    <form method="POST" style="display: flex; gap: 10px; align-items: end;">
                        <div class="form-group" style="margin: 0;">
                            <input type="text" name="guest_name" placeholder="Naam gast" required>
                        </div>
                        <div class="form-group" style="margin: 0;">
                            <input type="email" name="guest_email" placeholder="E-mail gast" required>
                        </div>
                        <button type="submit" name="invite_guest" class="btn btn-success">Uitnodigen</button>
                    </form>
                </div>
            <?php endif; ?>

            <?php if (empty($participants)): ?>
                <p>Nog geen deelnemers.</p>
            <?php else: ?>
                <div class="grid">
                    <?php foreach ($participants as $participant): ?>
                        <div class="activity-card" style="padding: 10px;">
                            <div>
                                <strong>
                                    <?php 
                                    if ($participant['user_name']) {
                                        echo htmlspecialchars($participant['user_name']);
                                    } else {
                                        echo htmlspecialchars($participant['guest_name']) . ' (Gast)';
                                    }
                                    ?>
                                </strong>
                                <?php if ($participant['user_email'] || $participant['guest_email']): ?>
                                    <br>
                                    <small>
                                        <?php echo htmlspecialchars($participant['user_email'] ?? $participant['guest_email']); ?>
                                    </small>
                                <?php endif; ?>
                            </div>
                            <div style="margin-top: 5px;">
                                <?php 
                                $statusClass = '';
                                $statusText = '';
                                switch($participant['status']) {
                                    case 'invited':
                                        $statusClass = 'alert';
                                        $statusText = 'Uitgenodigd';
                                        break;
                                    case 'confirmed':
                                        $statusClass = 'alert alert-success';
                                        $statusText = 'Bevestigd';
                                        break;
                                    case 'declined':
                                        $statusClass = 'alert alert-error';
                                        $statusText = 'Afgewezen';
                                        break;
                                }
                                ?>
                                <span class="<?php echo $statusClass; ?>" style="padding: 2px 8px; font-size: 0.8rem;">
                                    <?php echo $statusText; ?>
                                </span>
                            </div>

                            <?php if ($activity->getOrganizerId() == $user->getId() && $participant['user_id'] != $user->getId()): ?>
                                <form method="POST" style="margin-top: 10px;">
                                    <input type="hidden" name="participant_id" value="<?php echo $participant['id']; ?>">
                                    <select name="status" onchange="this.form.submit()" style="font-size: 0.8rem;">
                                        <option value="invited" <?php echo $participant['status'] === 'invited' ? 'selected' : ''; ?>>Uitgenodigd</option>
                                        <option value="confirmed" <?php echo $participant['status'] === 'confirmed' ? 'selected' : ''; ?>>Bevestigd</option>
                                        <option value="declined" <?php echo $participant['status'] === 'declined' ? 'selected' : ''; ?>>Afgewezen</option>
                                    </select>
                                    <input type="hidden" name="update_participation" value="1">
                                </form>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script>
        function confirmDelete() {
            if (confirm('Weet je zeker dat je deze activiteit wilt verwijderen? Dit kan niet ongedaan worden gemaakt.')) {
                window.location.href = 'api/delete_activity.php?id=<?php echo $activity->getId(); ?>';
            }
        }
    </script>
</body>
</html>
