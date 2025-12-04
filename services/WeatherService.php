<?php
class WeatherService {
    private $apiKey;
    private $baseUrl = 'http://api.weatherapi.com/v1';
    
    public function __construct() {
        // Note: You need to get a free API key from https://www.weatherapi.com/
        $this->apiKey = 'c2ee97d7d9634db89c8130445252411'; // Replace with actual API key
    }
    
    public function getWeatherForLocation($location, $date) {
        // Get current weather from WeatherAPI.com
        $url = $this->baseUrl . '/current.json?key=' . $this->apiKey . '&q=' . urlencode($location);
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode === 200 && $response) {
            $data = json_decode($response, true);
            if ($data && isset($data['current'])) {
                return $this->formatWeatherData($data);
            }
        }
        
        return null;
    }
    
    public function getForecastForLocation($location, $date) {
        // Get forecast from WeatherAPI.com
        $url = $this->baseUrl . '/forecast.json?key=' . $this->apiKey . '&q=' . urlencode($location) . '&days=1';
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode === 200 && $response) {
            $data = json_decode($response, true);
            if ($data && isset($data['current'])) {
                return $this->formatWeatherData($data);
            }
        }
        
        return null;
    }
    
    private function formatWeatherData($data) {
        return [
            'temperature' => $data['current']['temp_c'],
            'feels_like' => $data['current']['feelslike_c'],
            'condition' => $data['current']['condition']['text'],
            'icon' => $data['current']['condition']['icon'],
            'humidity' => $data['current']['humidity'],
            'wind_speed' => $data['current']['wind_kph'],
            'wind_direction' => $data['current']['wind_dir'],
            'pressure' => $data['current']['pressure_mb'],
            'visibility' => $data['current']['vis_km'],
            'uv_index' => $data['current']['uv'],
            'location' => [
                'name' => $data['location']['name'],
                'region' => $data['location']['region'],
                'country' => $data['location']['country'],
                'local_time' => $data['location']['localtime']
            ]
        ];
    }
    
    public function getWeatherIcon($iconCode) {
        // WeatherAPI.com provides direct icon URLs
        return 'https:' . $iconCode;
    }
}
