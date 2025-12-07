<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

# SS Data - Academic Survey Management System

A specialized Laravel application for managing university data, academic profiles, and conducting simulated QS World University Ranking surveys.

## 📚 Documentation

Full documentation is available in the `docs/` directory.

- **[Documentation Index](docs/INDEX.md)** - Start here.
- **[Development Guidelines](docs/GUIDELINES.md)** - Coding standards and architecture.
- **[Deployment Guide](docs/GUIDE_DEPLOYMENT.md)** - Setup and production deployment.

## 🚀 Quick Start

1. **Clone & Install**:
   ```bash
   git clone <repo>
   composer install
   npm install && npm run build
   ```

2. **Environment**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   # Configure DB in .env
   ```

3. **Database**:
   ```bash
   php artisan migrate --seed
   ```

4. **Run**:
   ```bash
   php artisan serve
   ```

## 🏗️ Core Domains

- **Universities**: Registry of institutions with multi-provider rankings.
- **Academics**: Faculty profiles with AI-assisted generation.
- **Surveys**: Simulated voting wizard for QS Academic Reputation.
- **Settings**: Dynamic system configuration and options.

## 🛠️ Technology Stack

- **Backend**: Laravel 11 (PHP 8.2+)
- **Frontend**: Blade + Tailwind CSS + Alpine.js
- **Database**: MySQL / MariaDB
- **AI Integration**: OpenRouter (Claude/GPT)

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
