<?php
require_once 'config/database.php';
require_once 'models/Activity.php';
require_once 'services/WeatherService.php';

// Get the outdoor activity (Company Picnic)
$activities = Activity::getAll();
foreach ($activities as $activity) {
    if ($activity->getType() === 'outdoor' && !$activity->getWeatherData()) {
        echo "Updating weather for: " . $activity->getTitle() . "\n";
        
        // Fetch weather data
        $weatherService = new WeatherService();
        $weatherData = $weatherService->getWeatherForLocation($activity->getLocation(), $activity->getDate());
        
        if ($weatherData) {
            $activity->setWeatherData($weatherData);
            $activity->save();
            echo "Weather data updated successfully!\n";
        } else {
            echo "Failed to fetch weather data. Trying with 'Amsterdam'...\n";
            $weatherData = $weatherService->getWeatherForLocation('Amsterdam', $activity->getDate());
            if ($weatherData) {
                $activity->setWeatherData($weatherData);
                $activity->save();
                echo "Weather data updated with Amsterdam weather!\n";
            }
        }
    }
}

echo "Done!\n";
?>
