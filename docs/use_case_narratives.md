# Use Case Narratives - Waar is dat feestje?

## Use Case 1: Gebruiker Registratie

**Narrative:**
Een nieuwe medewerker van Bedrijf X wil deelnemen aan bedrijfsactiviteiten. Hij opent de website en klikt op "Registreren". Hij vult zijn naam, e-mailadres en wachtwoord in. Na het versturen van het formulier wordt zijn account aangemaakt en kan hij direct inloggen om de beschikbare activiteiten te bekijken.

**Preconditions:**
- Gebruiker heeft een geldig e-mailadres
- Database is beschikbaar

**Main Flow:**
1. Gebruiker navigeert naar registratiepagina
2. Gebruiker vult naam, e-mail, wachtwoord en wachtwoord bevestiging
3. Systeem valideert input (vereiste velden, e-mail formaat, wachtwoord lengte)
4. Systeem controleert of e-mail nog niet in gebruik is
5. Systeem heeft wachtwoord en slaat gebruiker op in database
6. Gebruiker wordt doorgestuurd naar login pagina

**Alternative Flows:**
- **Invalid email:** Systeem toont foutmelding "Ongeldig e-mailadres"
- **Email exists:** Systeem toont foutmelding "Dit e-mailadres is al in gebruik"
- **Password mismatch:** Systeem toont foutmelding "Wachtwoorden komen niet overeen"

---

## Use Case 2: Activiteit Aanmaken

**Narrative:**
Een teamleider wil een teambuilding activiteit organiseren. Hij logt in en klikt op "Nieuwe Activiteit". Hij vult de titel "Team Building Workshop", beschrijving, datum, tijd, locatie "Conference Room A", en selecteert "Binnenactiviteit". Na het opslaan wordt de activiteit aangemaakt en alle gebruikers krijgen een notificatie.

**Preconditions:**
- Gebruiker is ingelogd
- Gebruiker heeft permissie om activiteiten aan te maken

**Main Flow:**
1. Gebruiker klikt op "Nieuwe Activiteit"
2. Gebruiker vult verplichte velden (titel, datum, tijd, locatie, type)
3. Optioneel: beschrijving en opmerkingen
4. Gebruiker klikt op "Activiteit Aanmaken"
5. Systeem valideert input
6. Systeem slaat activiteit op in database
7. Systeem genereert notificaties voor relevante gebruikers
8. Gebruiker wordt doorgestuurd naar activiteiten overzicht

**Alternative Flows:**
- **Missing required fields:** Systeem toont foutmelding met ontbrekende velden
- **Invalid date:** Systeem toont foutmelding "Datum moet in de toekomst liggen"
- **Outdoor activity:** Systeem haalt automatisch weerdata op

---

## Use Case 3: Activiteiten Bekijken en Filteren

**Narrative:**
Een medewerker wil zien welke activiteiten er beschikbaar zijn. Hij navigeert naar de activiteitenpagina en ziet een lijst van alle activiteiten. Hij wil alleen buitenactiviteiten zien, dus hij filtert op type "Buiten". Hij ziet nu alleen de bedrijfspicknic en de wandeling. Hij klikt op de picknic voor meer details.

**Preconditions:**
- Gebruiker is ingelogd
- Er zijn activiteiten in het systeem

**Main Flow:**
1. Gebruiker navigeert naar activiteitenpagina
2. Systeem toont lijst van alle activiteiten
3. Gebruiker gebruikt zoekveld of filters
4. Gebruiker selecteert filter criteria (type, status, zoekterm)
5. Systeem update lijst op basis van filters
6. Gebruiker klikt op activiteit voor details

**Alternative Flows:**
- **No results:** Systeem toont "Geen activiteiten gevonden"
- **Search query:** Gebruiker typt zoekterm en systeem filtert real-time

---

## Use Case 4: Kalender Weergave

**Narrative:**
Een manager wil de activiteiten voor december bekijken in kalender formaat. Hij navigeert naar de kalenderpagina en ziet december 2024. Hij ziet dat er op 15 december een workshop is en op 20 december een picknic. Hij klikt op "Volgende" om januari te bekijken en ziet de jaar-end party.

**Preconditions:**
- Gebruiker is ingelogd
- Er zijn activiteiten in de geselecteerde maand

**Main Flow:**
1. Gebruiker navigeert naar kalenderpagina
2. Systeem toont huidige maand in kalender formaat
3. Activiteiten worden getoond op respectievelijke datums
4. Gebruiker navigeert tussen maanden met vorige/volgende knoppen
5. Gebruiker klikt op activiteit voor details
6. Systeem toont maandstatistieken

**Alternative Flows:**
- **No activities:** Systeem toont lege kalender
- **Today highlight:** Huidige dag wordt gemarkeerd

---

## Use Case 5: Gast Uitnodigen

**Narrative:**
Een organisator wil een externe consultant uitnodigen voor een workshop. Hij opent de activiteit details en klikt op "Gast uitnodigen". Hij vult de naam "John Consultant" en e-mail "john@external.com". De gast wordt toegevoegd aan de deelnemerslijst met status "Uitgenodigd".

**Preconditions:**
- Gebruiker is ingelogd
- Gebruiker is organisator van de activiteit

**Main Flow:**
1. Gebruiker opent activiteit details
2. Gebruiker vult gast naam en e-mail
3. Systeem valideert e-mail formaat
4. Systeem voegt gast toe aan deelnemerslijst
5. Gast wordt getoond in deelnemersoverzicht
6. Status wordt ingesteld op "Uitgenodigd"

**Alternative Flows:**
- **Invalid email:** Systeem toont foutmelding "Ongeldig e-mailadres"
- **Already invited:** Systeem toont foutmelding "Deze gast is al uitgenodigd"

---

## Use Case 6: Notificaties Bekijken

**Narrative:**
Een gebruiker logt in en ziet dat er 3 ongelezen meldingen zijn. Hij klikt op "Meldingen" en ziet dat er een nieuwe activiteit is aangemaakt en een bestaande is bijgewerkt. Hij markeert de meldingen als gelezen en het tellertje in de navigatie verdwijnt.

**Preconditions:**
- Gebruiker is ingelogd
- Er zijn notificaties voor de gebruiker

**Main Flow:**
1. Gebruiker logt in
2. Systeem toont aantal ongelezen notificaties
3. Gebruiker navigeert naar notificatiepagina
4. Systeem toont lijst van notificaties met gelezen/ongelezen status
5. Gebruiker markeert notificaties als gelezen
6. Systeem update ongelezen teller

**Alternative Flows:**
- **No notifications:** Systeem toont "Geen meldingen gevonden"
- **Mark all read:** Gebruiker klikt op "Markeer alle als gelezen"

---

## Use Case 7: Weerinfo voor Buitenactiviteiten

**Narrative:**
Een organisator maakt een buitenactiviteit aan voor "Central Park" op 20 december. Het systeem detecteert dat het een buitenactiviteit is en haalt automatisch de weersvoorspelling op. De temperatuur is 8°C met bewolkt weer. Deze informatie wordt opgeslagen en getoond bij de activiteit details.

**Preconditions:**
- Activiteit type is "outdoor"
- Weather API key is geconfigureerd
- Locatie is geldig voor weather API

**Main Flow:**
1. Gebruiker creëert buitenactiviteit
2. Systeem detecteert type "outdoor"
3. Systeem haalt weerdata op via WeatherService
4. Systeem verwerkt en formatteert weerdata
5. Weerdata wordt opgeslagen in database
6. Weerinfo wordt getoond in activiteit details

**Alternative Flows:**
- **API failure:** Systeem toont "Weerinfo niet beschikbaar"
- **Invalid location:** Systeem gebruikt fallback weerdata
- **Future date:** Systeem probeert forecast API

---

## Use Case 8: Activiteit Status Beheren

**Narrative:**
Een organisator moet een activiteit annuleren door slecht weer. Hij opent de activiteit details, klikt op "Bewerken", en verandert de status van "Gepland" naar "Geannuleerd". Na het opslaan krijgen alle deelnemers een notificatie dat de activiteit is geannuleerd.

**Preconditions:**
- Gebruiker is ingelogd
- Gebruiker is organisator van de activiteit

**Main Flow:**
1. Gebruiker opent activiteit details
2. Gebruiker klikt op "Bewerken"
3. Gebruiker wijzigt status veld
4. Gebruiker slaat wijzigingen op
5. Systeem update activiteit in database
6. Systeem genereert notificaties voor deelnemers
7. Gebruiker wordt doorgestuurd naar activiteit details

**Alternative Flows:**
- **Unauthorized:** Systeem toont "Geen permissie om deze activiteit te bewerken"
- **Invalid status:** Systeem toont foutmelding voor ongeldige status
