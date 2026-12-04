# Laravel REST API Practice Project

A backend practice project built with Laravel to implement and test RESTful API endpoints, JSON response formatting, and external API consumption.

## Key Features
- **RESTful Endpoints:** Standard CRUD API routes returning structured JSON responses and proper HTTP status codes.
- **Request Validation:** Form Request validation for incoming API payloads.
- **External API Integration:** Fetching and parsing data from third-party HTTP endpoints using Laravel's HTTP client.

## Tech Stack
- PHP 8.4 / Laravel
- MySQL
- Postman / REST Client

## Local Setup
```bash
git clone https://github.com
cd api-project
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```
