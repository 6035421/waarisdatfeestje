<?php
if (!$user) {
    header('Location: index.php?page=login');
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
    $notes = $_POST['notes'] ?? '';
    
    if (empty($title) || empty($date) || empty($time) || empty($location) || empty($type)) {
        $error = 'Titel, datum, tijd, locatie en type zijn verplicht';
    } else {
        $activity = new Activity($title, $description, $date, $time, $location, $type, $user->getId());
        $activity->setNotes($notes);
        
        if ($activity->save()) {
            $success = 'Activiteit succesvol aangemaakt!';
            
            // Als de activiteit buiten is, fetch weather data
            if ($type === 'outdoor') {
                require_once 'services/WeatherService.php';
                $weatherService = new WeatherService();
                $weatherData = $weatherService->getWeatherForLocation($location, $date);
                if ($weatherData) {
                    $activity->setWeatherData($weatherData);
                    $activity->save();
                }
            }
            
            header('Location: index.php?page=activities');
            exit;
        } else {
            $error = 'Er is een fout opgetreden bij het aanmaken van de activiteit.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nieuwe Activiteit - Waar is dat feestje?</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">🎉 Waar is dat feestje?</div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php?page=activities">Activiteiten</a></li>
                <li><a href="index.php?page=logout">Uitloggen</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <h1>Nieuwe Activiteit Aanmaken</h1>
        
        <div class="card">
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="title">Titel *</label>
                    <input type="text" id="title" name="title" required value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="description">Beschrijving</label>
                    <textarea id="description" name="description"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                </div>

                <div class="grid" style="grid-template-columns: 1fr 1fr;">
                    <div class="form-group">
                        <label for="date">Datum *</label>
                        <input type="date" id="date" name="date" required value="<?php echo htmlspecialchars($_POST['date'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="time">Tijd *</label>
                        <input type="time" id="time" name="time" required value="<?php echo htmlspecialchars($_POST['time'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="location">Locatie *</label>
                    <input type="text" id="location" name="location" required value="<?php echo htmlspecialchars($_POST['location'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="type">Type activiteit *</label>
                    <select id="type" name="type" required>
                        <option value="">Kies een type</option>
                        <option value="indoor" <?php echo ($_POST['type'] ?? '') === 'indoor' ? 'selected' : ''; ?>>Binnenactiviteit</option>
                        <option value="outdoor" <?php echo ($_POST['type'] ?? '') === 'outdoor' ? 'selected' : ''; ?>>Buitenactiviteit</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="notes">Opmerkingen</label>
                    <textarea id="notes" name="notes"><?php echo htmlspecialchars($_POST['notes'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-success">Activiteit Aanmaken</button>
                    <a href="index.php?page=activities" class="btn btn-danger">Annuleren</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
