# Simple Student Management System

## Setup Instructions
1. Clone this repository.
2. Open terminal and run `composer install`.
3. Copy `.env.example` and rename it to `.env`.
4. Generate the app key by running `php artisan key:generate`.
5. Create a MySQL database named `student_management_db`.
6. Run database migrations using `php artisan migrate`.
7. Start the local server with `php artisan serve`.

## Environment Configuration Checklist
Ensure the following variables in the `.env` file match your local setup:
- DB_CONNECTION=mysql
- DB_HOST=127.0.0.1
- DB_PORT=3306
- DB_DATABASE=student_management_db
- DB_USERNAME=root
- DB_PASSWORD=