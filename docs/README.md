# Waar is dat feestje? - Project Documentatie

## Project Overzicht

"Waar is dat feestje?" is een webapplicatie ontwikkeld voor Bedrijf X om het plannen en beheren van bedrijfsactiviteiten te centraliseren. De applicatie lost problemen op zoals dubbel geboekte locaties, onduidelijke deelnemerslijsten en gebrek aan communicatie.

## Technische Stack

- **Backend**: PHP 8+ met Object Georiënteerd Programmeren
- **Database**: MySQL met PDO
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **API**: WeatherAPI.com voor weerinformatie
- **Architectuur**: MVC-patroon met Singleton Database Pattern

## Project Structuur

```
waarisdatfeestje/
├── config/
│   └── database.php          # Database configuratie (Singleton)
├── models/
│   ├── User.php             # User model met CRUD operaties
│   ├── Activity.php         # Activity model met CRUD operaties
│   └── Notification.php     # Notification systeem
├── views/
│   ├── home.php             # Hoofdpagina
│   ├── login.php            # Inlogpagina
│   ├── register.php         # Registratiepagina
│   ├── activities.php       # Activiteiten overzicht met zoek/filter
│   ├── calendar.php         # Kalender weergave
│   ├── create_activity.php  # Nieuwe activiteit aanmaken
│   ├── activity_details.php # Activiteit details
│   ├── edit_activity.php    # Activiteit bewerken
│   └── notifications.php    # Meldingen overzicht
├── services/
│   └── WeatherService.php   # Weer API integratie
├── api/
│   ├── weather.php          # Weather API endpoint
│   └── delete_activity.php  # Activity verwijderen
├── js/
│   └── app.js              # Frontend JavaScript modules
├── css/
│   └── style.css           # Styling
├── sql/
│   └── database_setup.sql  # Database schema
└── index.php               # Hoofd router
```

## Database Schema

### Users Table
- `id` (Primary Key)
- `name` - Gebruikersnaam
- `email` - Uniek e-mailadres
- `password` - Gehasht wachtwoord
- `created_at`, `updated_at` - Timestamps

### Activities Table
- `id` (Primary Key)
- `title`, `description` - Activiteit details
- `date`, `time` - Planning informatie
- `location` - Locatie
- `type` - ENUM('indoor', 'outdoor')
- `status` - ENUM('planned', 'cancelled', 'completed')
- `organizer_id` - Foreign key naar users
- `weather_data` - JSON data voor weerinfo
- `notes` - Optionele opmerkingen

### Activity Participants Table
- `id` (Primary Key)
- `activity_id` - Foreign key
- `user_id` - Foreign key (nullable voor gasten)
- `guest_name`, `guest_email` - Gast informatie
- `status` - ENUM('invited', 'confirmed', 'declined')

### Notifications Table
- `id` (Primary Key)
- `user_id` - Foreign key
- `activity_id` - Foreign key
- `message` - Notificatie tekst
- `type` - ENUM('activity_created', 'activity_updated', 'activity_cancelled', 'invitation')
- `is_read` - Boolean voor gelezen status

## Features

### Core Functionaliteiten
1. **Gebruikersbeheer**
   - Registratie en authenticatie
   - Profiel management

2. **Activiteitenbeheer**
   - Aanmaken, bewerken, verwijderen van activiteiten
   - Titels, beschrijvingen, datum/tijd, locatie
   - Type onderscheid (binnen/buiten)
   - Status tracking (gepland, geannuleerd, voltooid)

3. **Kalender Functionaliteit**
   - Maandelijkse kalender weergave
   - Activiteiten per dag
   - Navigatie tussen maanden
   - Statistieken per maand

4. **Zoek en Filter**
   - Zoeken op titel, beschrijving, locatie
   - Filteren op type (binnen/buiten)
   - Filteren op status

5. **Weather Integration**
   - Automatische weerdata voor buitenactiviteiten
   - WeatherAPI.com API integratie
   - Temperatuur, condities, luchtvochtigheid, wind, UV index

6. **Gast Uitnodiging Systeem**
   - Uitnodigen van mensen buiten het systeem
   - Gast registratie mogelijkheid
   - Deelnemersstatus tracking

7. **Notificatie Systeem**
   - Automatische notificaties bij activiteit wijzigingen
   - Ongelezen meldingen teller
   - Markeren als gelezen functionaliteit

## Object Georiënteerd Design

### Design Patterns
- **Singleton Pattern**: Database class voor connection management
- **Factory Pattern**: Activity en User creation
- **Observer Pattern**: Notification systeem

### Key Classes
1. **Database**: Singleton database connection manager
2. **User**: User authenticatie en profiel management
3. **Activity**: Core business logic voor activiteiten
4. **Notification**: Event-driven notificatie systeem
5. **WeatherService**: External API integratie

### Inheritance en Polymorphism
- Abstract base classes voor modellen
- Interface implementatie voor services
- Method overriding voor specifieke functionaliteit

## API Integratie

### WeatherAPI.com
- Endpoint: `https://api.weatherapi.com/v1`
- Current weather en forecast data
- JSON response verwerking
- Error handling en fallbacks

## Security

- Password hashing met PHP's `password_hash()`
- SQL injection preventie met PDO prepared statements
- XSS preventie met `htmlspecialchars()`
- Session management voor authenticatie
- Input validatie en sanitization

## Frontend JavaScript

### Modules
- **ActivityManager**: Main application class
- Form validation en error handling
- Weather API calls met async/await
- Search functionality met debounce
- Real-time UI updates

### Features
- Form validation
- Weather data fetching
- Search met auto-submit
- Notification display
- Responsive design

## Installatie

1. **Database Setup**
   ```bash
   mysql -u root -p < sql/database_setup.sql
   ```

2. **Configuratie**
   - Update `config/database.php` met database credentials
   - Vervang `YOUR_API_KEY_HERE` in `services/WeatherService.php`

3. **Web Server**
   - Plaats in XAMPP htdocs folder
   - Navigeer naar `http://localhost/waarisdatfeestje`

## Toekomstige Uitbreidingen

- Email notificaties
- Mobile app development
- Advanced filtering en sorting
- Activity templates
- Recurring activities
- File attachments voor activiteiten
- Advanced reporting en analytics

## Testing

- Unit tests voor model classes
- Integration tests voor API endpoints
- Frontend testing met JavaScript test frameworks
- Database testing met test data

## Performance Optimalisaties

- Database indexing op foreign keys
- Caching voor weather data
- Lazy loading voor large datasets
- Optimized queries met proper joins
- Frontend asset minification
