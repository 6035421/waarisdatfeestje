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

// Check if the date is in the future
$targetDate = new DateTime($date);
$today = new DateTime();
$daysDiff = $targetDate->diff($today)->days;

if ($targetDate > $today && $daysDiff <= 14) {
    // Use forecast for dates within 14 days (WeatherAPI.com supports up to 14 days)
    $weatherData = $weatherService->getForecastForLocation($location, $date);
} else {
    // Use current weather for dates further in the future or past dates
    $weatherData = $weatherService->getWeatherForLocation($location, $date);
}

if ($weatherData) {
    echo json_encode(['success' => true, 'weather' => $weatherData]);
} else {
    echo json_encode(['success' => false, 'error' => 'Weather data not available']);
}
?>
