# Installatiegids - Waar is dat feestje?

## Vereisten

### Software Requirements
- **PHP** 8.0 of hoger
- **MySQL** 5.7 of hoger / MariaDB 10.2 of hoger
- **Webserver** (Apache of Nginx)
- **Composer** (voor dependency management, optioneel)

### PHP Extensions
- PDO (MySQL)
- cURL (voor Weather API)
- JSON
- mbstring
- session

## Installatie Stappen

### 1. Database Setup

1. **Maak database aan:**
   ```sql
   CREATE DATABASE waarisdatfeestje;
   ```

2. **Importeer het database schema:**
   ```bash
   mysql -u [gebruiker] -p waarisdatfeestje < sql/database_setup.sql
   ```

3. **Controleer tabellen:**
   ```sql
   USE waarisdatfeestje;
   SHOW TABLES;
   ```

### 2. Project Bestanden

1. **Kopieer project bestanden** naar web server directory:
   ```bash
   cp -r waarisdatfeestje/ /var/www/html/
   # of voor XAMPP:
   cp -r waarisdatfeestje/ C:/xampp/htdocs/
   ```

2. **Stel permissies in** (Linux/Unix):
   ```bash
   chmod -R 755 /var/www/html/waarisdatfeestje
   chown -R www-data:www-data /var/www/html/waarisdatfeestje
   ```

### 3. Configuratie

1. **Database configuratie** - Bewerk `config/database.php`:
   ```php
   private $host = 'localhost';
   private $dbname = 'waarisdatfeestje';
   private $username = 'jouw_db_gebruiker';
   private $password = 'jouw_db_wachtwoord';
   ```

2. **Weather API Key** - Bewerk `services/WeatherService.php`:
   ```php
   private $apiKey = 'JOUW_WEATHERAPI_API_KEY';
   ```

   **API Key verkrijgen:**
   - Ga naar https://www.weatherapi.com/
   - Registreer een gratis account
   - Genereer een API key
   - Vervang de bestaande key in `services/WeatherService.php`

### 4. Web Server Configuratie

#### Apache (.htaccess)
Maak een `.htaccess` bestand in de project root:
```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php?page=$1 [QSA,L]

# Security headers
Header always set X-Content-Type-Options nosniff
Header always set X-Frame-Options DENY
Header always set X-XSS-Protection "1; mode=block"

# PHP settings
php_flag display_errors Off
php_value error_reporting E_ALL
```

#### Nginx
Voeg toe aan je Nginx configuratie:
```nginx
server {
    listen 80;
    server_name jouw-domein.com;
    root /var/www/html/waarisdatfeestje;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }
}
```

### 5. Test Installatie

1. **Navigeer naar de applicatie:**
   - Local: `http://localhost/waarisdatfeestje`
   - Productie: `http://jouw-domein.com`

2. **Test functionaliteiten:**
   - Registratie van nieuwe gebruiker
   - Inloggen met bestaande gebruiker
   - Aanmaken van activiteit
   - Bekijken van kalender
   - Zoeken en filteren

### 6. Standaard Gebruikers

Het database schema bevat standaard test gebruikers:
- **Email**: `admin@company.com` / **Wachtwoord**: `password`
- **Email**: `john@company.com` / **Wachtwoord**: `password`
- **Email**: `jane@company.com` / **Wachtwoord**: `password`

**Belangrijk:** Verander deze wachtwoorden in een productie omgeving!

## Troubleshooting

### Probleem: Blank witte scherm
**Oplossing:**
1. Controleer PHP errors: `error_reporting(E_ALL); ini_set('display_errors', 1);`
2. Controleer file permissies
3. Verifieer database connectie

### Probleem: Database connectie fout
**Oplossing:**
1. Controleer database credentials in `config/database.php`
2. Verifieer dat database bestaat
3. Controleer MySQL service status

### Probleem: Weather data niet beschikbaar
**Oplossing:**
1. Controleer API key in `services/WeatherService.php`
2. Verifieer internet connectie
3. Controleer cURL PHP extension

### Probleem: Sessions niet werkend
**Oplossing:**
1. Controleer `session_start()` aanwezigheid
2. Verifieer PHP session path permissies
3. Controleer browser cookie settings

### Probleem: 404 errors
**Oplossing:**
1. Controleer web server rewrite rules
2. Verifieer `.htaccess` bestand
3. Controleer file permissies

## Productie Setup

### Security Measures

1. **Verander standaard wachtwoorden:**
   ```sql
   UPDATE users SET password = '$2y$10$nieuw_gehasht_wachtwoord' WHERE email IN ('admin@company.com', 'john@company.com', 'jane@company.com');
   ```

2. **Configureer PHP settings** (`php.ini`):
   ```ini
   expose_php = Off
   display_errors = Off
   log_errors = On
   error_log = /var/log/php_errors.log
   ```

3. **Database security:**
   ```sql
   -- Maak dedicated database gebruiker
   CREATE USER 'waarisdatfeestje_user'@'localhost' IDENTIFIED BY 'sterk_wachtwoord';
   GRANT SELECT, INSERT, UPDATE, DELETE ON waarisdatfeestje.* TO 'waarisdatfeestje_user'@'localhost';
   FLUSH PRIVILEGES;
   ```

4. **File permissions:**
   ```bash
   chmod 644 config/database.php
   chmod 755 js/ css/ images/
   chmod 644 *.php
   ```

### Performance Optimalisatie

1. **Database indexing:**
   ```sql
   -- Extra indexes voor betere performance
   CREATE INDEX idx_activities_date ON activities(date);
   CREATE INDEX idx_activities_type ON activities(type);
   CREATE INDEX idx_activities_status ON activities(status);
   CREATE INDEX idx_notifications_user_read ON notifications(user_id, is_read);
   ```

2. **PHP OPcache inschakelen** (`php.ini`):
   ```ini
   opcache.enable=1
   opcache.memory_consumption=128
   opcache.max_accelerated_files=4000
   ```

3. **Browser caching** (.htaccess):
   ```apache
   <IfModule mod_expires.c>
       ExpiresActive On
       ExpiresByType text/css "access plus 1 month"
       ExpiresByType application/javascript "access plus 1 month"
       ExpiresByType image/png "access plus 1 month"
       ExpiresByType image/jpg "access plus 1 month"
   </IfModule>
   ```

### Backup Strategy

1. **Database backup script** (`backup.sh`):
   ```bash
   #!/bin/bash
   DATE=$(date +%Y%m%d_%H%M%S)
   mysqldump -u gebruiker -p waarisdatfeestje > /backups/waarisdatfeestje_$DATE.sql
   find /backups -name "waarisdatfeestje_*.sql" -mtime +7 -delete
   ```

2. **File backup:**
   ```bash
   tar -czf /backups/waarisdatfeestje_files_$DATE.tar.gz /var/www/html/waarisdatfeestje
   ```

### Monitoring

1. **Error logging:**
   ```php
   // In config/database.php
   $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
   ```

2. **Access logging** (.htaccess):
   ```apache
   LogFormat "%h %l %u %t \"%r\" %>s %b \"%{Referer}i\" \"%{User-Agent}i\"" combined
   CustomLog ${APACHE_LOG_DIR}/waarisdatfeestje_access.log combined
   ```

## Onderhoud

### Periodieke Taken

1. **Wekelijks:**
   - Database backups controleren
   - Error logs bekijken
   - Security updates controleren

2. **Maandelijks:**
   - Oude notificaties opruimen:
     ```sql
     DELETE FROM notifications WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY);
     ```
   - Database optimaliseren:
     ```sql
     OPTIMIZE TABLE users, activities, activity_participants, notifications;
     ```

3. **Per kwartaal:**
   - API key usage controleren
   - Performance monitoring
   - Security audit

### Updates

1. **Code updates:**
   ```bash
   git pull origin main
   # Test in staging environment first
   ```

2. **Database schema updates:**
   ```sql
   -- Create migration scripts for schema changes
   -- Always backup before schema changes
   ```

## Contact en Support

Bij problemen of vragen:
1. Controleer de troubleshooting sectie
2. Raadpleeg de documentatie in `docs/`
3. Check de error logs
4. Neem contact op met de development team
