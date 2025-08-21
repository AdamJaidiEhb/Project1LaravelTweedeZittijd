# Project1LaravelTweedeZittijd

## Overzicht
Dit is een dynamische website gebouwd met Laravel 11 voor de cursus **Toegepaste Informatica**.  
De site bevat een login-systeem, gebruikersprofielen, nieuwsitems, een FAQ-sectie en een contactformulier.  
Admins hebben toegang tot een beheerpaneel waar ze gebruikers, nieuwsitems en FAQ’s kunnen beheren.

---

## Installatie-instructies

Volg deze stappen om het project lokaal op te zetten:

1. **Clone de repository**
   ```bash
   git clone <url-van-je-repo>
   cd laravel-app

2. **Installeer dependencies**
composer install
npm install
npm run build

3. **Kopieer .env bestand**
cp .env.example .env

4. **Genereer de applicatiesleutel**
php artisan key:generate

5. **Voer migraties en seeders uit**
php artisan migrate:fresh --seed
Dit maakt de database-tabellen aan en voegt een standaard admin toe:

Username: admin

Email: admin@ehb.be

Password: Password!321

6. **Start de server**
Start de server

Open daarna http://127.0.0.1:8000
 in de browser.

## Functionaliteiten

Authenticatie: registreren, inloggen, uitloggen, wachtwoord resetten.

Gebruikersrollen: gewone gebruiker of admin.

Gebruikersbeheer: admins kunnen gebruikers admin maken of degraderen.

Profielpagina: publiek zichtbaar profiel, eigen gegevens bewerken, profielfoto uploaden.

Nieuwsitems:

Admins kunnen nieuws aanmaken, bewerken, verwijderen.

Nieuws heeft titel, afbeelding, content, publicatiedatum en optioneel tags.

Bezoekers kunnen nieuws bekijken (overzicht + detail).

FAQ:

Admins beheren categorieën en vraag/antwoord.

Bezoekers kunnen alle FAQ’s raadplegen.

Contactformulier:

Bezoekers kunnen admins contacteren via een formulier.

Admin ontvangt de inhoud via e-mail.

## Technische kenmerken

Laravel 11

MySQL database

Blade templates

TailwindCSS voor basis styling

Eloquent models met relaties:

One-to-many: categorie → FAQ

Many-to-many: nieuwsitems ↔ tags

Middleware voor admin-only routes

CSRF en XSS bescherming

Client-side validatie (HTML5 + Laravel validation)

## Extra informatie

Zorg dat je storage/ en bootstrap/cache/ schrijfrechten hebben (voor uploads & cache).

Afbeeldingen (bij nieuws en profielen) worden opgeslagen in storage/app/public. Vergeet niet de symlink:

