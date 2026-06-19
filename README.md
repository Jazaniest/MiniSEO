<p align="center">
<a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a>
</p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About MiniSEO

**MiniSEO** is a complete archery scoring system web application built with Laravel 13. It provides a comprehensive solution for managing archery events, scoring, real-time leaderboard, and live display.

### Features

- **Event Management** - Create, edit, and manage archery events
- **Athlete Management** - CRUD athletes with bib numbers, clubs, divisions, and categories
- **Target Placement** - Automatic round-robin target placement (max 4 athletes per target)
- **Live Scoring** - Smartphone-friendly scoring with buttons [10, 9, 8, 7, 6, 5, 4, 3, 2, 1, M]
- **Real-time Leaderboard** - Auto-updates every 5 seconds with filters by division and category
- **Live Display** - Fullscreen TV/monitor mode for viewing rankings in real-time
- **QR Code Generation** - Unique QR codes per target for easy mobile scoring access
- **Export** - PDF and CSV exports for event rankings
- **Role-based Access** - Admin (full control), Scorer (scoring), Viewer (read-only)
- **PWA Support** - Progressive Web App for offline usage

## Key Components

### Database Schema
- **Events** - Event details (name, date, location)
- **Athletes** - Participant information with divisions/categories
- **Targets** - Target numbers with automatic placement
- **Scores** - Arrow scores (0-10 or 'M' for miss)
- **Users** - Authentication with role-based permissions

### Livewire Components
- **Admin Module** - Complete CRUD for all entities
- **Scoring Module** - Real-time target scoring with auto-save
- **Leaderboard** - Dynamic ranking display with filters
- **Live Display** - Fullscreen viewer mode for presentations

### Export System
- **PDF Export** - Formatted ranking reports
- **CSV Export** - Spreadsheet-compatible data
- **QR Codes** - Target access for mobile scoring

## Technology Stack

- **Framework**: Laravel 13 (PHP 8.4+)
- **Database**: SQLite
- **Frontend**: Tailwind CSS, Livewire (real-time)
- **PWA**: Service Worker, Web App Manifest
- **Exports**: dompdf (PDF), maatwebsite/excel (CSV)
- **QR Codes**: simplesoftwareio/simple-qrcode

## Quick Start

### Prerequisites
- PHP 8.4+
- Composer

### Installation

1. Clone the repository
2. Install dependencies:
```bash
cd mini seo
composer install
npm install
npm run dev
```

3. Configure database (SQLite is default):
```bash
# Edit .env if needed
DB_DATABASE=C:/path/to/database.sqlite
```

4. Run migrations and seed default users:
```bash
php artisan migrate --seed
```

5. Serve the application:
```bash
php artisan serve --host=0.0.0.0 --port=8000
```

### Default Users
After running `php artisan migrate --seed`, you will have:

- **Admin**: `admin@miniseo.local` / `password` (role: admin)
- **Scorer**: `scorer@miniseo.local` / `password` (role: scorer)
- **Viewer**: `viewer@miniseo.local` / `password` (role: viewer)

### Access Paths

| Feature | URL | Role |
|---------|-----|------|
| **Login** | `/login` | All |
| **Scoring** | `/score/target/{target_number}` | auth |
| **Ranking** | `/ranking` | All |
| **Live Display** | `/live` | All |
| **Admin Panel** | `/admin/` | admin |
| **QR Code** | `/qr/{target_number}` | All |

### Development

For live reloading and hot module replacement:
```bash
php artisan serve --host=0.0.0.0 --port=8000 --watch
```

### Testing

```bash
php artisan test
```

## Architecture

### Database Design
The application uses a normalized database schema with proper foreign key relationships:
- **Events** → **Divisions/Categories** → **Athletes** → **Scores**
- **Targets** placed in **Target-Athlete** pivot
- **Ends** track scoring rounds per target

### Live Features

#### Real-time Updates
- Leaderboard auto-refreshes every 5 seconds via Livewire polling
- Live display shows current rankings
- Scoring updates instantly for all connected devices

#### Mobile Optimized
- Responsive design for smartphones
- Touch-friendly score buttons
- QR codes for quick target access

### Security

- **Authentication** - Laravel's built-in auth system
- **Role-Based Access Control** - Custom middleware for admin/scorer/viewer roles
- **CSRF Protection** - Laravel's built-in middleware
- **Session Security** - Encrypted sessions

## PWA Implementation

The application is a Progressive Web App with:

- **Service Worker** - Offline caching for core pages
- **Web App Manifest** - Install to home screen
- **Responsive Design** - Works on desktop, tablet, and mobile

## Folder Structure

```
.
├── app/
│   ├── Models/              # Eloquent models
│   ├── Http/
│   │   ├── Controllers/    # API controllers
│   │   ├── Livewire/       # Livewire components
│   │   └── Middleware/      # Custom middleware
│   └── Providers/          # Laravel providers
│
├── config/                 # Laravel config
├── database/               # Migrations and seeders
├── public/                 # Static assets (manifest, sw.js)
├── resources/
│   ├── views/             # Blade templates
│   ├── css/               # Tailwind CSS
│   └── js/                # Application JS
├── routes/                 # Route definitions
└── storage/               # Storage directory
```

## Project Commands

| Command | Description |
|---------|-------------|
| `php artisan migrate --seed` | Setup database with default data |
| `php artisan serve` | Start development server |
| `php artisan route:list` | List all application routes |

## Contributing

Contributions are welcome! Please follow the [Laravel contribution guidelines](https://laravel.com/docs/contributions).

## Code of Conduct

Please review our [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct) before contributing.

## Security Vulnerabilities

If you discover a security vulnerability, please email [security@laravel.com](mailto:security@laravel.com) immediately.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
