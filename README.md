# ChronoDesk

A digital calendar and event management system built with Laravel 11.

## Features
- Monthly, weekly, daily and list calendar views
- Create, edit and delete events with color coding
- Category management
- Event reminders with email and in-app notifications
- Real-time notification bell
- Dashboard with upcoming events overview
- Agenda list view with filters

## Requirements
- PHP 8.2+
- MySQL
- Node.js 18+
- Composer

## Installation
1. Clone the repository
   ```
   git clone https://github.com/Vaishnavi1325/ChronoDesk.git
   cd chronodesk
   ```

2. Install dependencies
   ```
   composer install
   npm install
   ```

3. Configure environment
   ```
   cp .env.example .env
   php artisan key:generate
   ```

4. Set up database
   Create a MySQL database called chronodesk
   Update DB_* values in .env
   ```
   php artisan migrate
   ```

5. Configure mail (Mailtrap recommended for development)
   Update MAIL_* values in .env

6. Build assets
   ```
   npm run build
   ```

7. Start the application (3 terminals required)
   ```
   Terminal 1: php artisan serve
   Terminal 2: php artisan queue:work
   Terminal 3: php artisan schedule:work
   ```

8. Visit http://127.0.0.1:8000

## Tech Stack
- Laravel 11
- FullCalendar.js
- Alpine.js
- Tailwind CSS
- MySQL
- Laravel Breeze (authentication)
- Laravel Notifications (email + in-app)
