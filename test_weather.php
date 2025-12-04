<?php
// Simple test script to debug weather API
require_once 'services/WeatherService.php';

echo "Testing WeatherAPI.com integration...\n\n";

$weatherService = new WeatherService();

// Test with a simple location
$location = 'Amsterdam';
$date = date('Y-m-d');

echo "Testing location: $location\n";
echo "Date: $date\n\n";

// Test current weather
echo "=== Testing Current Weather ===\n";
$weatherData = $weatherService->getWeatherForLocation($location, $date);

if ($weatherData) {
    echo "SUCCESS: Weather data received!\n";
    echo "Temperature: " . $weatherData['temperature'] . "°C\n";
    echo "Condition: " . $weatherData['condition'] . "\n";
    echo "Humidity: " . $weatherData['humidity'] . "%\n";
    echo "Wind: " . $weatherData['wind_speed'] . " km/h\n";
    echo "Pressure: " . $weatherData['pressure'] . " mb\n";
    echo "UV Index: " . $weatherData['uv_index'] . "\n";
    echo "Location: " . $weatherData['location']['name'] . "\n";
} else {
    echo "FAILED: No weather data received\n";
}

echo "\n=== Testing Forecast Weather ===\n";
$forecastData = $weatherService->getForecastForLocation($location, $date);

if ($forecastData) {
    echo "SUCCESS: Forecast data received!\n";
    echo "Temperature: " . $forecastData['temperature'] . "°C\n";
    echo "Condition: " . $forecastData['condition'] . "\n";
} else {
    echo "FAILED: No forecast data received\n";
}

echo "\n=== Raw API Test ===\n";
// Test direct API call
$apiKey = 'c2ee97d7d9634db89c8130445252411';
$url = 'http://api.weatherapi.com/v1/current.json?key=' . $apiKey . '&q=' . urlencode($location);

echo "URL: $url\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

echo "HTTP Code: $httpCode\n";
echo "CURL Error: $curlError\n";

if ($response) {
    echo "Response received:\n";
    $data = json_decode($response, true);
    if ($data) {
        echo "JSON decoded successfully\n";
        if (isset($data['error'])) {
            echo "API Error: " . $data['error']['message'] . "\n";
            echo "Error Code: " . $data['error']['code'] . "\n";
        } else {
            echo "Current temp: " . $data['current']['temp_c'] . "°C\n";
            echo "Condition: " . $data['current']['condition']['text'] . "\n";
        }
    } else {
        echo "Failed to decode JSON\n";
        echo "Raw response: " . substr($response, 0, 200) . "...\n";
    }
} else {
    echo "No response received\n";
}
?>
