# Class Diagram - Waar is dat feestje?

## Overview

Dit document beschrijft de class diagram voor het "Waar is dat feestje" project, inclusief de relaties tussen verschillende klassen en hun verantwoordelijkheden.

## Core Classes

### 1. Database (Singleton Pattern)
```php
class Database {
    - static $instance: Database
    - connection: PDO
    
    + static getInstance(): Database
    + getConnection(): PDO
    - __construct()
}
```

**Verantwoordelijkheden:**
- Database connectie management
- Singleton pattern implementatie
- PDO connectie setup

**Relaties:**
- Gebruikt door alle Model classes

---

### 2. User
```php
class User {
    - id: int
    - name: string
    - email: string
    - password: string
    - created_at: DateTime
    - updated_at: DateTime
    
    + __construct(name, email, password)
    + getId(): int
    + getName(): string
    + setName(name): void
    + getEmail(): string
    + setEmail(email): void
    + save(): bool
    + findById(id): User|null
    + findByEmail(email): User|null
    + authenticate(email, password): User|null
    + getAll(): User[]
    + emailExists(email): bool
    + getActivities(): Activity[]
}
```

**Verantwoordelijkheden:**
- Gebruiker authenticatie
- Profiel management
- Activiteit relaties

**Relaties:**
- Heeft 0..* Activities (als organizer)
- Heeft 0..* ActivityParticipants
- Heeft 0..* Notifications

---

### 3. Activity
```php
class Activity {
    - id: int
    - title: string
    - description: string
    - date: string
    - time: string
    - location: string
    - type: string ('indoor'|'outdoor')
    - status: string ('planned'|'cancelled'|'completed')
    - organizer_id: int
    - weather_data: array
    - notes: string
    - created_at: DateTime
    - updated_at: DateTime
    
    + __construct(title, description, date, time, location, type, organizer_id)
    + getId(): int
    + getTitle(): string
    + setTitle(title): void
    + getDescription(): string
    + setDescription(description): void
    + getDate(): string
    + setDate(date): void
    + getTime(): string
    + setTime(time): void
    + getLocation(): string
    + setLocation(location): void
    + getType(): string
    + setType(type): void
    + getStatus(): string
    + setStatus(status): void
    + getOrganizerId(): int
    + setWeatherData(weather_data): void
    + getWeatherData(): array
    + getFormattedDate(): string
    + getFormattedTime(): string
    + save(): bool
    + findById(id): Activity|null
    + getAll(): Activity[]
    + getUpcomingActivities(): Activity[]
    + search(query, type, status): Activity[]
    + delete(): bool
    + addParticipant(userId, guestName, guestEmail): bool
    + getParticipants(): array
    + getOrganizer(): User
}
```

**Verantwoordelijkheden:**
- Activiteit management
- Deelnemer management
- Weerdata integratie

**Relaties:**
- Heeft 1 User (organizer)
- Heeft 0..* ActivityParticipants
- Heeft 0..* Notifications

---

### 4. Notification
```php
class Notification {
    - id: int
    - user_id: int
    - activity_id: int
    - message: string
    - type: string ('activity_created'|'activity_updated'|'activity_cancelled'|'invitation')
    - is_read: bool
    - created_at: DateTime
    
    + __construct(user_id, activity_id, message, type)
    + save(): bool
    + createForActivity(activity, type, excludeUserId): void
    + generateMessage(activity, type, isOrganizer): string
    + getUserNotifications(userId, limit): array
    + getUnreadCount(userId): int
    + markAsRead(notificationId, userId): bool
    + markAllAsRead(userId): bool
    + deleteOldNotifications(days): bool
}
```

**Verantwoordelijkheden:**
- Notificatie management
- Event-driven updates
- Gelezen status tracking

**Relaties:**
- Heeft 1 User
- Heeft 1 Activity

---

### 5. WeatherService
```php
class WeatherService {
    - apiKey: string
    - baseUrl: string
    
    + __construct()
    + getWeatherForLocation(location, date): array|null
    + getForecastForLocation(location, date): array|null
    + formatWeatherData(weatherData): array
    + getWeatherIcon(iconCode): string
}
```

**Verantwoordelijkheden:**
- Externe API integratie
- Weerdata ophalen en formatteren
- Error handling voor API calls

**Relaties:**
- Gebruikt door Activity class

---

### 6. ActivityManager (Frontend JavaScript)
```javascript
class ActivityManager {
    - searchTimeout: int
    
    + constructor()
    + init(): void
    + setupEventListeners(): void
    + setupFormValidation(): void
    + setupWeatherIntegration(): void
    + handleFormSubmit(event): void
    + validateField(event): void
    + showFieldError(field, message): void
    + clearFieldError(field): void
    + isValidEmail(email): bool
    + handleTypeChange(event): void
    + checkWeatherForOutdoor(): Promise<void>
    + fetchWeatherData(location, date): Promise<void>
    + displayWeatherInfo(weather): void
    + showWeatherError(message): void
    + showWeatherInfo(): void
    + handleSearch(event): void
    + debounce(func, wait): Function
}
```

**Verantwoordelijkheden:**
- Frontend form validation
- Weather API calls
- Search functionality
- UI interactions

---

## Database Relations

### ActivityParticipants Table
```php
class ActivityParticipant {
    - id: int
    - activity_id: int
    - user_id: int|null
    - guest_name: string|null
    - guest_email: string|null
    - status: string ('invited'|'confirmed'|'declined')
    - invited_at: DateTime
    
    // Methods are handled in Activity class
}
```

**Relaties:**
- Heeft 1 Activity
- Heeft 0..1 User (nullable voor gasten)

---

## Class Relationships

### Inheritance en Composition
- **Database**: Singleton pattern, geen inheritance
- **Model Classes**: Geen inheritance, maar shared patterns
- **Service Classes**: Composition met Model classes

### Association Types
1. **One-to-One**: Activity → Organizer (User)
2. **One-to-Many**: User → Activities (als organizer)
3. **One-to-Many**: Activity → Participants
4. **One-to-Many**: User → Notifications
5. **One-to-Many**: Activity → Notifications

### Dependencies
- **User** → Database
- **Activity** → Database, WeatherService, Notification
- **Notification** → Database
- **WeatherService** → External API (OpenWeatherMap)

---

## Design Patterns Gebruikt

### 1. Singleton Pattern
- **Database**: Zorgt voor één database connectie instance
- **Implementatie**: Private constructor, static getInstance()

### 2. Factory Pattern (Impliciet)
- **User::findById()**: Factory methode voor User creation
- **Activity::findById()**: Factory methode voor Activity creation

### 3. Observer Pattern (Event-driven)
- **Notification::createForActivity()**: Automatic notification triggers
- **Activity save()**: Triggers notification creation

### 4. Service Layer Pattern
- **WeatherService**: Separate service for external API logic
- **API endpoints**: Separate layer for HTTP handling

---

## Data Flow

### Activity Creation Flow
1. User submits form → ActivityManager.validateField()
2. Form validation → Activity.__construct()
3. Activity.save() → Database query
4. Activity.save() → Notification.createForActivity()
5. Notification.save() → Database query

### Weather Integration Flow
1. Activity type = 'outdoor' → WeatherService.getWeatherForLocation()
2. WeatherService → External API call
3. WeatherService.formatWeatherData() → Activity.setWeatherData()
4. Activity.save() → Database met weather data

### Notification Flow
1. Activity wijziging → Notification.createForActivity()
2. Notification.generateMessage() → Notification.__construct()
3. Notification.save() → Database query
4. User interface → Notification.getUserNotifications()

---

## Security Consideraties

### Input Validation
- **User class**: Email validation, password hashing
- **Activity class**: Required field validation
- **ActivityManager**: Client-side validation

### Database Security
- **Database class**: PDO prepared statements
- **All models**: Parameter binding

### Authentication
- **User::authenticate()**: Password verification
- **Session management**: User state tracking

---

## Extensibility Points

### Future Classes
1. **EmailService**: For email notifications
2. **ReportService**: For analytics and reporting
3. **FileService**: For activity attachments
4. **CalendarService**: For external calendar integration

### Interface Opportunities
1. **ModelInterface**: Common model methods
2. **ServiceInterface**: Service contract definitions
3. **NotificationInterface**: Multiple notification channels

---

## Performance Optimizations

### Database Indexing
- Primary keys op alle tables
- Foreign key constraints
- Index op user.email (unique)
- Index op activity.date, activity.type

### Caching Strategies
- Weather data caching (24 uur)
- User session caching
- Activity list caching per user

### Lazy Loading
- Participants only loaded when needed
- Weather data only for outdoor activities
- Notifications only when accessed
