# PetPulse SL - IWT Week 9 Assignment

A collaborative PHP + MySQL web project for pet care services.

This repository contains multiple feature modules developed under `src/`, including:
- Home and navigation
- Pet care services
- Veterinary service pages and appointment management
- User registration/login/profile management
- Contact Us message management
- Supplier inventory dashboard
- Payment management

## Tech Stack

- PHP (procedural style)
- MySQL / MariaDB
- HTML, CSS, JavaScript
- Local server environment such as XAMPP or WAMP

## Project Structure

- `src/Amaya/` - Home pages + payment management module
- `src/Azmil/` - Pet care and related dashboard pages
- `src/chathurya/` - User account module (signup/login/profile)
- `src/Manusha/` - Veterinary pages + appointment management
- `src/Sandeepa/Contact Us/` - Contact form and message management
- `src/Sandeepa/Supplier DashBoard/` - Supplier inventory dashboard

## Prerequisites

- PHP 8.x (PHP 7.4+ should also work for this code style)
- MySQL server
- Apache server (or any PHP-capable web server)
- Browser

## Local Setup (XAMPP Example)

1. Copy this project folder into your web root, for example:
   - `C:/xampp/htdocs/Assignment Submit`
2. Start `Apache` and `MySQL` from XAMPP Control Panel.
3. Open phpMyAdmin and create the following databases (from current connection files):
   - `onlinepetcaredb`
   - `iwt`
   - `petcarejc`
   - `appointment`
   - `messagems`
   - `inventoryms`
4. Import SQL tables/data for each module if you have `.sql` dump files.
   - Note: SQL dump files are not included in this repository.
5. If your MySQL credentials are different from default `root` + empty password, update connection files accordingly.

## Database Connection Files

These files currently use local MySQL connections:
- `src/Amaya/config.php` -> database `onlinepetcaredb`
- `src/Azmil/dbc.php` -> database `iwt`
- `src/chathurya/connection.php` -> database `petcarejc`
- `src/Manusha/connect.php` -> database `appointment`
- `src/Sandeepa/Contact Us/config.php` -> database `messagems`
- `src/Sandeepa/Supplier DashBoard/config.php` -> database `inventoryms`

## Run the Project

After setup, open in browser:
- Main home page:
  - `http://localhost/Assignment%20Submit/src/Amaya/home.html`

From the home page, navigation links route to other modules.

## Notes

- This project is split by contributor folders, so each module may have its own data model and DB connection.
- Keep folder names unchanged (including spaces like `Contact Us` and `Supplier DashBoard`) because existing links depend on them.

## Suggested Repository Additions

For cleaner GitHub publishing, you can optionally add:
- `.gitignore` for environment/log/temp files
- SQL dump files under a `database/` folder
- Screenshots in a `docs/` folder

## License

This repository is for academic use (IWT assignment).
