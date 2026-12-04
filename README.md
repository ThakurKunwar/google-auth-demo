# Laravel Google OAuth2 Login Demo

A Laravel authentication demo implementing "Sign in with Google" using **Laravel Socialite**.

## Key Features
- **Google OAuth2 Flow:** Redirects users to Google's consent screen and handles the OAuth callback securely.
- **Account Linking & Creation:** Automatically authenticates existing users or creates a new local user record from their Google profile data.
- **Session Management:** Seamless login/logout handling integrated with Laravel's built-in authentication guard.

## Tech Stack
- PHP 8.4 / Laravel
- Laravel Socialite (Google OAuth2)
- Tailwind CSS & Vite
- MySQL

## Local Setup
```bash
git clone https://github.com
cd google-auth-demo
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
```

Add your Google OAuth credentials to `.env`:
```env
GOOGLE_CLIENT_ID=your_google_client_id
GOOGLE_CLIENT_SECRET=your_google_client_secret
GOOGLE_REDIRECT_URI=http://127.0.0
```

Run migrations and start the server:
```bash
php artisan migrate
php artisan serve
```
