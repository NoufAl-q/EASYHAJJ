# Easy Hajj

A simple PHP + MySQL web application for booking Hajj campaign packages. Pilgrims can browse available packages, submit a reservation, and manage (view/update/delete) their existing booking.

## Features

- **Home** — landing page with a welcome section.
- **Packages** — browse Hajj campaign packages with live client-side search/filtering.
- **Book Now** — reservation form with client-side and server-side validation, duplicate-booking prevention.
- **Manage Bookings** — look up a booking by Customer ID, then update or delete it.
- **Contact Us** — contact form with client-side validation.

## Tech Stack

- PHP (`mysqli`)
- MySQL
- HTML / CSS / vanilla JavaScript

## Project Structure

```
.
├── index.html              # Home page
├── packages.html            # Package listing + search
├── booking.php               # Reservation form + insert logic
├── manage_bookings.php       # Lookup + update/delete UI
├── actions.php                # Handles update/delete requests
├── contact.html               # Contact form (client-side only)
├── dbconnection.php          # Shared DB connection
├── Tables.php                  # One-off script to create tables
├── Style.css
└── sql/easyhajj_db.sql        # Database schema + seed data
```

## Local Setup

1. Install a local PHP + MySQL stack (e.g. [XAMPP](https://www.apachefriends.org/) or MAMP).
2. Place this project folder inside your server's web root (e.g. `htdocs/EasyHajj`).
3. Create the database by importing the schema:
   ```
   mysql -u root -p < sql/easyhajj_db.sql
   ```
   or import `sql/easyhajj_db.sql` via phpMyAdmin.
4. The default DB connection assumes a local MySQL server at `localhost` with user `root` and no password (see `dbconnection.php`). Update these values to match your local setup if needed.
5. Start Apache/MySQL and open `http://localhost/EasyHajj/index.html` in your browser.

## Notes

- This is a learning/portfolio project — the contact form is client-side only and does not send data anywhere.
- Database credentials in this repo are local development defaults only.
