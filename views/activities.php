<?php
if (!$user) {
    header('Location: index.php?page=login');
    exit;
}

$search = $_GET['search'] ?? '';
$type = $_GET['type'] ?? '';
$status = $_GET['status'] ?? '';

// Zoek en filter activiteiten
$activities = [];
if ($search || $type || $status) {
    $activities = Activity::search($search, $type, $status);
} else {
    $activities = Activity::getAll();
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activiteiten - Waar is dat feestje?</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">🎉 Waar is dat feestje?</div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php?page=create_activity" class="btn btn-success">Nieuwe Activiteit</a></li>
                <li><a href="index.php?page=logout">Uitloggen</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <h1>Activiteiten</h1>
        
        <div class="card">
            <h2>Zoek en Filter</h2>
            <form method="GET" class="grid" style="grid-template-columns: 2fr 1fr 1fr auto;">
                <div class="form-group">
                    <input type="text" name="search" placeholder="Zoek activiteiten..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="form-group">
                    <select name="type">
                        <option value="">Alle types</option>
                        <option value="indoor" <?php echo $type === 'indoor' ? 'selected' : ''; ?>>Binnen</option>
                        <option value="outdoor" <?php echo $type === 'outdoor' ? 'selected' : ''; ?>>Buiten</option>
                    </select>
                </div>
                <div class="form-group">
                    <select name="status">
                        <option value="">Alle statussen</option>
                        <option value="planned" <?php echo $status === 'planned' ? 'selected' : ''; ?>>Gepland</option>
                        <option value="cancelled" <?php echo $status === 'cancelled' ? 'selected' : ''; ?>>Geannuleerd</option>
                        <option value="completed" <?php echo $status === 'completed' ? 'selected' : ''; ?>>Voltooid</option>
                    </select>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn">Filteren</button>
                </div>
            </form>
        </div>

        <?php if (empty($activities)): ?>
            <div class="card">
                <p>Geen activiteiten gevonden.</p>
            </div>
        <?php else: ?>
            <?php foreach ($activities as $activity): ?>
                <div class="activity-card">
                    <h3><?php echo htmlspecialchars($activity->getTitle()); ?></h3>
                    <div class="activity-meta">
                        📅 <?php echo $activity->getFormattedDate(); ?> om <?php echo $activity->getFormattedTime(); ?><br>
                        📍 <?php echo htmlspecialchars($activity->getLocation()); ?><br>
                        🏷️ <?php echo $activity->getType() == 'outdoor' ? 'Buitenactiviteit' : 'Binnenactiviteit'; ?> | 
                        Status: <?php 
                        switch($activity->getStatus()) {
                            case 'planned': echo 'Gepland'; break;
                            case 'cancelled': echo 'Geannuleerd'; break;
                            case 'completed': echo 'Voltooid'; break;
                        }
                        ?>
                    </div>
                    
                    <?php if ($activity->getDescription()): ?>
                        <p><?php echo htmlspecialchars($activity->getDescription()); ?></p>
                    <?php endif; ?>

                    <?php if ($activity->getType() === 'outdoor' && $activity->getWeatherData()): ?>
                        <div class="weather-info">
                            <strong>🌤️ Weersvoorspelling:</strong> 
                            <?php 
                            $weather = $activity->getWeatherData();
                            if (isset($weather['temperature'])) {
                                echo $weather['temperature'] . '°C';
                                if (isset($weather['condition'])) {
                                    echo ' - ' . $weather['condition'];
                                }
                            } else {
                                echo 'Weerinfo niet beschikbaar';
                            }
                            ?>
                        </div>
                    <?php endif; ?>

                    <div class="mt-20">
                        <strong>Organisator:</strong> <?php echo htmlspecialchars($activity->getOrganizer()->getName()); ?>
                    </div>

                    <div class="mt-20">
                        <a href="index.php?page=activity_details&id=<?php echo $activity->getId(); ?>" class="btn">Details</a>
                        <?php if ($activity->getOrganizerId() == $user->getId()): ?>
                            <a href="index.php?page=edit_activity&id=<?php echo $activity->getId(); ?>" class="btn">Bewerken</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>
</body>
</html>
