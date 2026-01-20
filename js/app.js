import { EventManager } from './modules/EventManager.js';
import { FormValidator } from './modules/FormValidator.js';
import { WeatherManager } from './modules/WeatherManager.js';

class ActivityManager extends EventManager {
    static instance = null;
    
    constructor() {
        if (ActivityManager.instance) {
            return ActivityManager.instance;
        }
        
        super();
        this.formValidator = null;
        this.weatherManager = new WeatherManager();
        this.searchTimeout = null;
        ActivityManager.instance = this;
    }

    init() {
        this.setupEventListeners();
        this.setupFormValidation();
        this.setupWeatherIntegration();
    }

    setupEventListeners() {
        // Formulier submissies
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            this.addEventListener(form, 'submit', this.handleFormSubmit);
        });

        // Activiteit type wijziging voor weersintegratie
        const typeSelect = document.getElementById('type');
        if (typeSelect) {
            this.addEventListener(typeSelect, 'change', this.handleTypeChange);
        }

        // Zoekfunctionaliteit
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput) {
            this.addEventListener(searchInput, 'input', ActivityManager.debounce(this.handleSearch.bind(this), 300));
        }
    }

    setupFormValidation() {
        // Initialiseer form validator voor alle formulieren
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            new FormValidator(form);
        });
    }

    setupWeatherIntegration() {
        const locationInput = document.getElementById('location');
        const dateInput = document.getElementById('date');
        const typeSelect = document.getElementById('type');

        if (locationInput && dateInput && typeSelect) {
            [locationInput, dateInput, typeSelect].forEach(element => {
                this.addEventListener(element, 'change', this.checkWeatherForOutdoor);
            });
        }
    }

    handleFormSubmit(event) {
        const form = event.target;
        const submitButton = form.querySelector('button[type="submit"]');
        
        if (submitButton) {
            submitButton.disabled = true;
            submitButton.textContent = 'Bezig...';
            
            // Herstel na 3 seconden als form niet verzonden wordt
            setTimeout(() => {
                submitButton.disabled = false;
                submitButton.textContent = submitButton.getAttribute('data-original-text') || 'Versturen';
            }, 3000);
        }
    }

    handleTypeChange(event) {
        const type = event.target.value;
        const weatherDiv = document.querySelector('.weather-info');
        
        if (type === 'outdoor') {
            this.showWeatherInfo();
        } else if (weatherDiv) {
            weatherDiv.style.display = 'none';
        }
    }

    async checkWeatherForOutdoor() {
        const type = document.getElementById('type').value;
        const location = document.getElementById('location').value;
        const date = document.getElementById('date').value;
        
        if (type === 'outdoor' && location && date) {
            await this.fetchWeatherData(location, date);
        }
    }

    async fetchWeatherData(location, date) {
        try {
            const weather = await this.weatherManager.fetchWeatherData(location, date);
            this.weatherManager.displayWeatherInfo(weather);
        } catch (error) {
            this.weatherManager.showWeatherError('Weerinfo niet beschikbaar');
        }
    }

    showWeatherInfo() {
        const weatherDiv = document.querySelector('.weather-info');
        if (weatherDiv) {
            weatherDiv.style.display = 'block';
        }
    }

    handleSearch(event) {
        const searchValue = event.target.value;
        const form = event.target.closest('form');
        
        if (form) {
            // Auto-submit zoekactie met debounce
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                form.submit();
            }, 500);
        }
    }

    // Static factory method
    static getInstance() {
        if (!ActivityManager.instance) {
            ActivityManager.instance = new ActivityManager();
        }
        return ActivityManager.instance;
    }

    // Static method om notificaties te tonen
    static showNotification(message, type = 'info') {
        EventManager.createNotification(message, type);
    }
}

// Initialiseer de applicatie wanneer DOM volledig geladen is
document.addEventListener('DOMContentLoaded', () => {
    ActivityManager.getInstance();
});

// Hulpfuncties
export function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('nl-NL', { 
        day: 'numeric', 
        month: 'long', 
        year: 'numeric' 
    });
}

export function formatTime(timeString) {
    return timeString.substring(0, 5);
}

// Exporteer de hoofdklasse voor gebruik in andere modules
export { ActivityManager };
