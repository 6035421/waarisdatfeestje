<?php
header('Content-Type: application/json');

require_once '../services/WeatherService.php';

$location = $_GET['location'] ?? '';
$date = $_GET['date'] ?? '';

if (empty($location)) {
    echo json_encode(['success' => false, 'error' => 'Location is required']);
    exit;
}

$weatherService = new WeatherService();

// Check of de datum in de toekomst valt
$targetDate = new DateTime($date);
$today = new DateTime();
$daysDiff = $targetDate->diff($today)->days;

if ($targetDate > $today && $daysDiff <= 14) {
    // Gebruik de vooruitzichtservice voor datums binnen 14 dagen
    $weatherData = $weatherService->getForecastForLocation($location, $date);
} else {
    // Gebruik de huidige weersservice voor datums verder in de toekomst of verleden datums
    $weatherData = $weatherService->getWeatherForLocation($location, $date);
}

if ($weatherData) {
    echo json_encode(['success' => true, 'weather' => $weatherData]);
} else {
    echo json_encode(['success' => false, 'error' => 'Weather data not available']);
}
?>
