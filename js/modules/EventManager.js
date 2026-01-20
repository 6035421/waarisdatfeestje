export class EventManager {
    static eventListeners = new Map();
    
    constructor() {
        this.init();
    }

    init() {
        // Overschrijf deze methode in de subclasses
    }

    addEventListener(element, event, handler, options = {}) {
        if (!EventManager.eventListeners.has(element)) {
            EventManager.eventListeners.set(element, []);
        }
        
        element.addEventListener(event, handler.bind(this), options);
        EventManager.eventListeners.get(element).push({ event, handler, options });
    }

    removeAllEventListeners(element) {
        if (EventManager.eventListeners.has(element)) {
            const listeners = EventManager.eventListeners.get(element);
            listeners.forEach(({ event, handler }) => {
                element.removeEventListener(event, handler);
            });
            EventManager.eventListeners.delete(element);
        }
    }

    // Valideer de basis email structuur
    static validateEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    static debounce(func, wait) {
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

    static createNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type}`;
        notification.textContent = message;
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            max-width: 300px;
            padding: 10px 15px;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.remove();
        }, 5000);
        
        return notification;
    }
}
