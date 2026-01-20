<?php
if (!$user) {
    header('Location: index.php?page=login');
    exit;
}

// Haal de activiteit op
$activityId = $_GET['id'] ?? 0;
$activity = Activity::findById($activityId);

// Controleer of de activiteit bestaat en of de gebruiker de organizer is
if (!$activity || $activity->getOrganizerId() != $user->getId()) {
    header('Location: index.php?page=activities');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';
    $location = $_POST['location'] ?? '';
    $type = $_POST['type'] ?? '';
    $status = $_POST['status'] ?? '';
    $notes = $_POST['notes'] ?? '';
    
    if (empty($title) || empty($date) || empty($time) || empty($location) || empty($type)) {
        $error = 'Titel, datum, tijd, locatie en type zijn verplicht';
    } else {
        $activity->setTitle($title);
        $activity->setDescription($description);
        $activity->setDate($date);
        $activity->setTime($time);
        $activity->setLocation($location);
        $activity->setType($type);
        $activity->setStatus($status);
        $activity->setNotes($notes);
        
        if ($activity->save()) {
            $success = 'Activiteit succesvol bijgewerkt!';
            
            // Update weer informatie als de activiteit buiten is
            if ($type === 'outdoor') {
                require_once 'services/WeatherService.php';
                $weatherService = new WeatherService();
                $weatherData = $weatherService->getWeatherForLocation($location, $date);
                if ($weatherData) {
                    $activity->setWeatherData($weatherData);
                    $activity->save();
                }
            }
            
            header('Location: index.php?page=activity_details&id=' . $activity->getId());
            exit;
        } else {
            $error = 'Er is een fout opgetreden bij het bijwerken van de activiteit.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activiteit Bewerken - Waar is dat feestje?</title>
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
            <a href="index.php?page=activity_details&id=<?php echo $activity->getId(); ?>" class="btn">← Terker naar details</a>
        </div>

        <h1>Activiteit Bewerken</h1>
        
        <div class="card">
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="title">Titel *</label>
                    <input type="text" id="title" name="title" required value="<?php echo htmlspecialchars($activity->getTitle()); ?>">
                </div>

                <div class="form-group">
                    <label for="description">Beschrijving</label>
                    <textarea id="description" name="description"><?php echo htmlspecialchars($activity->getDescription()); ?></textarea>
                </div>

                <div class="grid" style="grid-template-columns: 1fr 1fr;">
                    <div class="form-group">
                        <label for="date">Datum *</label>
                        <input type="date" id="date" name="date" required value="<?php echo htmlspecialchars($activity->getDate()); ?>">
                    </div>

                    <div class="form-group">
                        <label for="time">Tijd *</label>
                        <input type="time" id="time" name="time" required value="<?php echo htmlspecialchars($activity->getTime()); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="location">Locatie *</label>
                    <input type="text" id="location" name="location" required value="<?php echo htmlspecialchars($activity->getLocation()); ?>">
                </div>

                <div class="grid" style="grid-template-columns: 1fr 1fr;">
                    <div class="form-group">
                        <label for="type">Type activiteit *</label>
                        <select id="type" name="type" required>
                            <option value="">Kies een type</option>
                            <option value="indoor" <?php echo $activity->getType() === 'indoor' ? 'selected' : ''; ?>>Binnenactiviteit</option>
                            <option value="outdoor" <?php echo $activity->getType() === 'outdoor' ? 'selected' : ''; ?>>Buitenactiviteit</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="status">Status *</label>
                        <select id="status" name="status" required>
                            <option value="planned" <?php echo $activity->getStatus() === 'planned' ? 'selected' : ''; ?>>Gepland</option>
                            <option value="cancelled" <?php echo $activity->getStatus() === 'cancelled' ? 'selected' : ''; ?>>Geannuleerd</option>
                            <option value="completed" <?php echo $activity->getStatus() === 'completed' ? 'selected' : ''; ?>>Voltooid</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="notes">Opmerkingen</label>
                    <textarea id="notes" name="notes"><?php echo htmlspecialchars($activity->getNotes()); ?></textarea>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-success">Wijzigingen Opslaan</button>
                    <a href="index.php?page=activity_details&id=<?php echo $activity->getId(); ?>" class="btn btn-danger">Annuleren</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
