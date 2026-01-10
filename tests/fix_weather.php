<?php
require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/../config/database.php';

echo "Fixing weather data for existing outdoor activities...\n\n";

// Krijg alle activiteiten
$activities = Activity::getAll();
$weatherService = new WeatherService();

foreach ($activities as $activity) {
    echo "Processing: " . $activity->getTitle() . "\n";
    echo "Type: " . $activity->getType() . "\n";
    echo "Location: " . $activity->getLocation() . "\n";
    
    if ($activity->getType() === 'outdoor') {
        $currentWeather = $activity->getWeatherData();
        
        if (!$currentWeather) {
            echo "No weather data found. Fetching...\n";
            
            // Probeer verschillende locatienamen als de originele niet werkt
            $locations = [
                $activity->getLocation() . ', Netherlands',  
                $activity->getLocation() . ', NL',          
                $activity->getLocation() . ', Nederland', 
                'Amsterdam, Netherlands',  // Fallback naar een grote stad met land
                'Rotterdam, Netherlands',
                'Utrecht, Netherlands',
                'Den Haag, Netherlands'
            ];
            
            $weatherData = null;
            foreach ($locations as $loc) {
                echo "Trying location: $loc\n";
                $weatherData = $weatherService->getWeatherForLocation($loc, $activity->getDate());
                
                if ($weatherData) {
                    echo "Success with location: $loc\n";
                    break;
                }
            }
            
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
            } else {
                echo "Failed to fetch weather data for all locations\n";
            }
        } else {
            echo "Weather data already exists:\n";
            echo "Temperature: " . $currentWeather['temperature'] . "°C\n";
            echo "Condition: " . $currentWeather['condition'] . "\n";
        }
    } else {
        echo "Indoor activity - skipping weather\n";
    }
    
    echo "----------------------------------------\n";
}

echo "\nDone!\n";
echo "You can now refresh the activities page to see weather information.\n";
?>
