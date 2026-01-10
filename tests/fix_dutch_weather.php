<?php
require_once 'config/database.php';
require_once 'models/Activity.php';
require_once 'services/WeatherService.php';

echo "Fixing weather data for Dutch locations...\n\n";

// Krijg alle activiteiten
$activities = Activity::getAll();
$weatherService = new WeatherService();

foreach ($activities as $activity) {
    echo "Processing: " . $activity->getTitle() . "\n";
    echo "Type: " . $activity->getType() . "\n";
    echo "Location: " . $activity->getLocation() . "\n";
    
    if ($activity->getType() === 'outdoor') {
        // Noteer de locaties die niet correct zijn
        $locationMapping = [
            'Central Park' => 'Amsterdam, Netherlands',
            'Den Haag' => 'Den Haag, Netherlands',
            'The Hague' => 'Den Haag, Netherlands',
            'Rotterdam' => 'Rotterdam, Netherlands',
            'Utrecht' => 'Utrecht, Netherlands',
            'Amsterdam' => 'Amsterdam, Netherlands'
        ];
        
        $originalLocation = $activity->getLocation();
        $mappedLocation = $locationMapping[$originalLocation] ?? $originalLocation . ', Netherlands';
        
        echo "Mapped location: $mappedLocation\n";
        
        echo "Fetching weather for: $mappedLocation\n";
        $weatherData = $weatherService->getWeatherForLocation($mappedLocation, $activity->getDate());
        
        if ($weatherData) {
            // Update de activiteit met weerdata
            $activity->setWeatherData($weatherData);
            
            // Sla op in de database
            $db = Database::getInstance()->getConnection();
            $stmt = $db->prepare("UPDATE activities SET weather_data = ? WHERE id = ?");
            $stmt->execute([json_encode($weatherData), $activity->getId()]);
            
            echo "Weather data updated successfully!\n";
            echo "Temperature: " . $weatherData['temperature'] . "°C\n";
            echo "Condition: " . $weatherData['condition'] . "\n";
            echo "API Location: " . $weatherData['location']['name'] . "\n";
            echo "Country: " . $weatherData['location']['country'] . "\n";
        } else {
            echo "Failed to fetch weather data\n";
        }
    } else {
        echo "Indoor activity - skipping weather\n";
    }
    
    echo "----------------------------------------\n";
}

echo "\nDone!\n";
echo "Weather data should now show correct Dutch locations.\n";
?>
