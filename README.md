# STS Inspection Portal (Laravel 10)

Web application for **INSPECTION SURVEILLANCE SAFETY TECHNICAL COMPANY FOR INSPECTION** (CR No. `7055544238`), built with **Laravel 10**.

## Features Included
- **Branded Login Page (`/login`)**: Secure Laravel session authentication with STS Navy (`#1B2845`) & Gold (`#D99B16`) styling.
- **Sidebar Dashboard (`/dashboard`)**: Summary metrics (Total, Passed, Conditional, Failed) and recent inspection reports.
- **Inspection Form (`/inspections/create`)**: Covers all 12 core services from the company profile (Amusement Rides Inspection, Inspection Services, Infrastructure Services, Safety & Surveillance, Entertainment Services, Testing & Laboratory Services, Technical Inspection, Environmental Testing, Machinery Inspection, Soil Testing & Analysis, Inflatable Games Inspection, Concrete Slab Inspection) plus Construction & Building Works, with a 5-point technical/safety checklist.
- **Print-Ready A4 Report (`/inspections/{id}/print`)**: Official company letterhead (CR No. 7055544238, Riyadh address, management contacts), structured inspection table, checklist results, findings/recommendations, and 3 signature blocks (`window.print()` / Save as PDF).
- **Company & Services Page (`/company-profile`)**: Full company overview, leadership contacts, and all 12 service categories.

## Setup Instructions (Local / XAMPP / Laragon)

1. **Create a fresh Laravel 10 project** (or install dependencies if copying into an existing Laravel 10 skeleton):
   ```bash
   composer create-project "laravel/laravel:^10.0" sts-inspection
   cd sts-inspection
   ```
2. **Copy the files from this archive** (`app/`, `database/`, `public/`, `resources/`, `routes/`, `.env.example`) into your Laravel 10 project root, overwriting matching files.
3. **Configure `.env`**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update `DB_DATABASE=sts_inspection`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`, and create the `sts_inspection` database in MySQL.
4. **Run Migrations & Seed Default Accounts**:
   ```bash
   php artisan migrate --seed
   ```
5. **Start the Server**:
   ```bash
   php artisan serve
   ```
   Open `http://127.0.0.1:8000` in your browser.

## Default Login Credentials (Seeded)
- **Manager Account**: `adnanmanager18@gmail.com` / `password123`
- **Inspector Account**: `inspector@sts-inspection.sa` / `password123`
