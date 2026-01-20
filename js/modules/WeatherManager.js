import { EventManager } from './EventManager.js';

export class WeatherManager extends EventManager {
    static API_BASE_URL = '/api/weather.php';
    static CACHE_DURATION = 5 * 60 * 1000; // 5 minuten
    static weatherCache = new Map();

    constructor() {
        super();
    }

    init() {
        // Weer manager heeft geen initialisatie nodig
    }

    async fetchWeatherData(location, date) {
        const cacheKey = `${location}-${date}`;
        const cached = WeatherManager.weatherCache.get(cacheKey);
        
        // Check cache first
        if (cached && (Date.now() - cached.timestamp) < WeatherManager.CACHE_DURATION) {
            return cached.data;
        }

        try {
            const response = await fetch(`${WeatherManager.API_BASE_URL}?location=${encodeURIComponent(location)}&date=${date}`);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const data = await response.json();
            
            if (data.success && data.weather) {
                // Cache het resultaat
                WeatherManager.weatherCache.set(cacheKey, {
                    data: data.weather,
                    timestamp: Date.now()
                });
                
                return data.weather;
            } else {
                throw new Error(data.error || 'Weerdata niet beschikbaar');
            }
        } catch (error) {
            console.error('Weer fetch error:', error);
            throw error;
        }
    }

    displayWeatherInfo(weather, containerSelector = '.weather-info') {
        const container = document.querySelector(containerSelector);
        if (!container) return null;

        const iconUrl = weather.icon ? `https:${weather.icon}` : '';
        
        container.innerHTML = `
            <h4>🌤️ Weersvoorspelling</h4>
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                ${iconUrl ? `<img src="${iconUrl}" alt="${weather.condition}" style="width: 50px; height: 50px;">` : ''}
                <div>
                    <strong>${weather.temperature}°C</strong>
                    ${weather.feels_like ? `(gevoel als ${weather.feels_like}°C)` : ''}<br>
                    <span>${weather.condition}</span>
                </div>
            </div>
            <div class="weather-details" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 8px; font-size: 0.9rem;">
                ${weather.humidity ? `<div>💧 Luchtvochtigheid: ${weather.humidity}%</div>` : ''}
                ${weather.wind_speed ? `<div>💨 Wind: ${weather.wind_speed} km/h ${weather.wind_direction || ''}</div>` : ''}
                ${weather.pressure ? `<div>🌡️ Luchtdruk: ${weather.pressure} mb</div>` : ''}
                ${weather.uv_index ? `<div>☀️ UV Index: ${weather.uv_index}</div>` : ''}
            </div>
        `;
        
        container.style.display = 'block';
        return container;
    }

    showWeatherError(message, containerSelector = '.weather-info') {
        const container = document.querySelector(containerSelector);
        if (!container) return null;

        container.innerHTML = `
            <div style="color: #e74c3c; padding: 10px; border: 1px solid #e74c3c; border-radius: 5px; background: #fdf2f2;">
                ⚠️ ${message}
            </div>
        `;
        
        container.style.display = 'block';
        return container;
    }

    static clearCache() {
        WeatherManager.weatherCache.clear();
    }

    static getCacheSize() {
        return WeatherManager.weatherCache.size;
    }

    static formatTemperature(temp, unit = 'C') {
        return `${Math.round(temp)}°${unit}`;
    }

    static getWeatherEmoji(condition) {
        const conditionLower = condition.toLowerCase();
        if (conditionLower.includes('sun') || conditionLower.includes('clear')) return '☀️';
        if (conditionLower.includes('cloud')) return '☁️';
        if (conditionLower.includes('rain')) return '🌧️';
        if (conditionLower.includes('snow')) return '❄️';
        if (conditionLower.includes('storm') || conditionLower.includes('thunder')) return '⛈️';
        if (conditionLower.includes('wind')) return '💨';
        return '🌤️';
    }
}
