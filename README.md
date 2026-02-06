# realestate-laravel-api
Laravel APIs + React Frontend - Full-stack - Learning Project

# Real Estate Laravel API

## Setup
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve

## API endpoints
GET /api/v1/real-estates
POST /api/v1/real-estates
GET /api/v1/real-estates/{id}
PUT /api/v1/real-estates/{id}
DELETE /api/v1/real-estates/{id}

## Tests
php artisan test

