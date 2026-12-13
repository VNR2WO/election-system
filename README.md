
# Election Management System

A web-based Election Management System built with **Laravel 13**, designed to manage election records, candidates, political parties, election positions, and election processes across different levels of government.

## Features

- **Election Management** – Create and manage elections.
- **Candidate Management** – Register, update, and manage candidate profiles.
- **Political Party Management** – Manage political parties and independent candidates.
- **Election Positions** – Manage positions such as President, Senator, Governor, Mayor, and Councilor.
- **Geographic Coverage** – Support Philippine administrative divisions, including regions, provinces, cities/municipalities, and barangays.
- **User Management** – Manage system users and account approvals.
- **Role-Based Access Control** – Control access based on assigned user roles and permissions.
- **Data Management** – Support archiving, soft deletion, and permanent deletion where appropriate.

## Technology Stack

| Technology | Purpose |
|---|---|
| Laravel 13 | Backend Framework |
| PHP | Server-side Programming |
| MySQL | Database |
| HTML5 | Web Structure |
| CSS3 | Styling |
| JavaScript | Frontend Interactivity |
| Composer | PHP Dependency Management |
| Node.js & NPM | Frontend Asset Management |

## System Requirements

- PHP 8.3 or higher (check Laravel 13 requirements)
- Composer
- MySQL or MariaDB
- Node.js and NPM
- Laravel 13
- XAMPP (for local development)

## Installation

### 1. Clone the Repository

```bash
git clone <repository-url>
```

### 2. Navigate to the Project Directory

```bash
cd election-system
```

### 3. Install PHP Dependencies

```bash
composer install
```

### 4. Create Environment File

```bash
copy .env.example .env
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Configure Database

Create a MySQL database named:

```text
election_system
```

Update your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=election_system
DB_USERNAME=root
DB_PASSWORD=
```

### 7. Run Database Migrations

```bash
php artisan migrate
```

### 8. Install Frontend Dependencies

```bash
npm install
```

### 9. Build Frontend Assets

```bash
npm run build
```

### 10. Start the Development Server

```bash
php artisan serve
```

Visit:

http://127.0.0.1:8000

## Development Commands

Run Laravel development server:

```bash
php artisan serve
```

Run database migrations:

```bash
php artisan migrate
```

Create a new migration:

```bash
php artisan make:migration create_table_name
```

Clear application cache:

```bash
php artisan optimize:clear
```

Run tests:

```bash
php artisan test
```

## Project Structure

```text
election-system/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   ├── Models/
│   └── Providers/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
├── package.json
└── README.md
```

## Security

- Authentication and authorization for protected system functions.
- Role-based access restrictions.
- Input validation and data sanitization.
- Secure password hashing.
- CSRF protection.
- Controlled user account registration and approval.

## Development Status

**Status:** In Development

This project is currently under development. Features, database structures, and system modules may change as development progresses.

## License

This project is developed for educational and organizational purposes.
