# Logistics Dashboard (Frontend)

This repository contains the frontend application for AI-powered proximity alerts for warehouse deliveries. Built with Laravel and Blade, it provides a user-friendly dashboard to interact with the [flask-proximity-alert](https://github.com/pau-snchz/flask-proximity-alert) backend API.

---

## Features

- **Input Delivery Coordinates:** Easily input latitude and longitude for delivery locations.
- **Radius Selection:** Choose proximity alert radius (100m, 250m, 500m).
- **Proximity Check:** Instantly see if a delivery is within the warehouse's alert radius.
- **Interactive Map:** Visualizes warehouse, delivery location, and alert radius using Leaflet.js.
- **Responsive UI:** Optimized for desktop and mobile devices.
- **Color-coded Alerts:** Clear feedback on proximity status.

---

## Getting Started

### Prerequisites

- PHP 8.1+
- Composer
- Node.js & npm (for frontend assets)
- [Laravel](https://laravel.com/)

### Installation

```bash
git clone https://github.com/pau-snchz/logistics-dashboard.git
cd logistics-dashboard
composer install
cp .env.example .env
php artisan key:generate
```

### Database Migration

Before running the application, set up your database and run the migrations:

1. **Configure your `.env` database settings:**
    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=logistics_dashboard
    DB_USERNAME=your_db_user
    DB_PASSWORD=your_db_password
    ```

2. **Create the database in your database system (e.g., MySQL):**
    ```sql
    CREATE DATABASE logistics_dashboard;
    ```

3. **Run the Laravel migrations:**
    ```bash
    php artisan migrate
    ```

This will set up all necessary tables for the dashboard.

### Build Frontend Assets

```bash
npm install
npm run build
```

### Running the App

```bash
php artisan serve
```

Visit [http://localhost:8000](http://localhost:8000) in your browser.

---

## Usage

1. Enter delivery latitude and longitude.
2. Select the desired proximity radius.
3. Click "Check Proximity" to get instant feedback.
4. View warehouse and delivery markers on the interactive map.

---

## Technologies Used

- **Laravel** (PHP)
- **Blade** (templating)
- **Tailwind CSS** (styling)
- **Leaflet.js** (maps)
