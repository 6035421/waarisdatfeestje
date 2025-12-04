class ActivityManager {
    constructor() {
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.setupFormValidation();
        this.setupWeatherIntegration();
    }

    setupEventListeners() {
        // Form submissions
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            form.addEventListener('submit', this.handleFormSubmit.bind(this));
        });

        // Activity type change for weather
        const typeSelect = document.getElementById('type');
        if (typeSelect) {
            typeSelect.addEventListener('change', this.handleTypeChange.bind(this));
        }

        // Search functionality
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput) {
            searchInput.addEventListener('input', this.debounce(this.handleSearch.bind(this), 300));
        }
    }

    setupFormValidation() {
        const requiredFields = document.querySelectorAll('[required]');
        requiredFields.forEach(field => {
            field.addEventListener('blur', this.validateField.bind(this));
        });
    }

    setupWeatherIntegration() {
        const locationInput = document.getElementById('location');
        const dateInput = document.getElementById('date');
        const typeSelect = document.getElementById('type');

        if (locationInput && dateInput && typeSelect) {
            [locationInput, dateInput, typeSelect].forEach(element => {
                element.addEventListener('change', this.checkWeatherForOutdoor.bind(this));
            });
        }
    }

    handleFormSubmit(event) {
        const form = event.target;
        const submitButton = form.querySelector('button[type="submit"]');
        
        if (submitButton) {
            submitButton.disabled = true;
            submitButton.textContent = 'Bezig...';
            
            // Re-enable after 3 seconds if form doesn't submit
            setTimeout(() => {
                submitButton.disabled = false;
                submitButton.textContent = submitButton.getAttribute('data-original-text') || 'Versturen';
            }, 3000);
        }
    }

    validateField(event) {
        const field = event.target;
        const value = field.value.trim();
        const isRequired = field.hasAttribute('required');
        
        if (isRequired && !value) {
            this.showFieldError(field, 'Dit veld is verplicht');
        } else if (field.type === 'email' && value && !this.isValidEmail(value)) {
            this.showFieldError(field, 'Voer een geldig e-mailadres in');
        } else {
            this.clearFieldError(field);
        }
    }

    showFieldError(field, message) {
        this.clearFieldError(field);
        
        const errorDiv = document.createElement('div');
        errorDiv.className = 'field-error';
        errorDiv.textContent = message;
        errorDiv.style.color = '#e74c3c';
        errorDiv.style.fontSize = '0.9rem';
        errorDiv.style.marginTop = '5px';
        
        field.parentNode.appendChild(errorDiv);
        field.style.borderColor = '#e74c3c';
    }

    clearFieldError(field) {
        const existingError = field.parentNode.querySelector('.field-error');
        if (existingError) {
            existingError.remove();
        }
        field.style.borderColor = '';
    }

    isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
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
        const weatherDiv = document.querySelector('.weather-info');
        
        if (weatherDiv) {
            weatherDiv.innerHTML = '<p>🌤️ Weerinfo wordt opgehaald...</p>';
            weatherDiv.style.display = 'block';
        }

        try {
            const response = await fetch(`api/weather.php?location=${encodeURIComponent(location)}&date=${date}`);
            const data = await response.json();
            
            if (data.success && data.weather) {
                this.displayWeatherInfo(data.weather);
            } else {
                this.showWeatherError('Weerinfo niet beschikbaar');
            }
        } catch (error) {
            this.showWeatherError('Fout bij ophalen van weerdata');
        }
    }

    displayWeatherInfo(weather) {
        const weatherDiv = document.querySelector('.weather-info');
        if (!weatherDiv) return;

        const iconUrl = weather.icon ? `https:${weather.icon}` : '';
        
        weatherDiv.innerHTML = `
            <h4>🌤️ Weersvoorspelling</h4>
            <div style="display: flex; align-items: center; gap: 10px;">
                ${iconUrl ? `<img src="${iconUrl}" alt="${weather.condition}" style="width: 50px; height: 50px;">` : ''}
                <div>
                    <strong>${weather.temperature}°C</strong>
                    ${weather.feels_like ? `(gevoel als ${weather.feels_like}°C)` : ''}<br>
                    <span>${weather.condition}</span>
                </div>
            </div>
            ${weather.humidity ? `<div>💧 Luchtvochtigheid: ${weather.humidity}%</div>` : ''}
            ${weather.wind_speed ? `<div>💨 Wind: ${weather.wind_speed} km/h ${weather.wind_direction || ''}</div>` : ''}
            ${weather.pressure ? `<div>🌡️ Luchtdruk: ${weather.pressure} mb</div>` : ''}
            ${weather.uv_index ? `<div>☀️ UV Index: ${weather.uv_index}</div>` : ''}
        `;
        
        weatherDiv.style.display = 'block';
    }

    showWeatherError(message) {
        const weatherDiv = document.querySelector('.weather-info');
        if (!weatherDiv) return;

        weatherDiv.innerHTML = `<p style="color: #e74c3c;">${message}</p>`;
        weatherDiv.style.display = 'block';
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
            // Auto-submit search form with debounce
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                form.submit();
            }, 500);
        }
    }

    debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
}

// Initialize the application when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new ActivityManager();
});

// Utility functions
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('nl-NL', { 
        day: 'numeric', 
        month: 'long', 
        year: 'numeric' 
    });
}

function formatTime(timeString) {
    return timeString.substring(0, 5);
}

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type}`;
    notification.textContent = message;
    notification.style.position = 'fixed';
    notification.style.top = '20px';
    notification.style.right = '20px';
    notification.style.zIndex = '1000';
    notification.style.maxWidth = '300px';
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 5000);
}
