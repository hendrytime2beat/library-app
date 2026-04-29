# Library Management Application

A Laravel-based library management system with PostgreSQL database.

## Features

- **Authentication**: Secure login system
- **Master Data Management**:
  - Members (Member ID, Name, Birth Date)
  - Books (Title, Publisher, Dimensions, Stock)
- **Transaction Management**:
  - Book Borrowing (Borrow date, Member, Book)
  - Book Return (Return date, Book)
- **Dashboard**: Weekly borrowing statistics with interactive charts

## Tech Stack

- **Framework**: Laravel 11
- **Database**: PostgreSQL
- **Frontend**: Tailwind CSS + Chart.js
- **Theme**: Yellow/Gold color scheme

## Requirements

- PHP >= 8.2
- Composer
- PostgreSQL
- PDO PostgreSQL Extension

## Installation

### 1. Install Dependencies

```bash
composer install
```

### 2. Configure Environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` with your database credentials:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=library_db
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

### 3. Create Database

```bash
createdb -U prepz library_db
```

### 4. Run Migrations

```bash
php artisan migrate
```

### 5. Seed Database (Optional)

```bash
php artisan db:seed
```

This will create:
- Admin user: `admin@library.com` / `password`
- 5 sample members
- 8 sample books
- 15 sample borrowing records

### 6. Start Development Server

```bash
php artisan serve
```

Visit: `http://localhost:8000`

## Default Login

- **Email**: `admin@library.com`
- **Password**: `password`

## Database Structure

### Entity Relationship Diagram

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        string password
        boolean is_admin
        timestamp created_at
        timestamp updated_at
    }
    MEMBERS {
        bigint id PK
        string member_number UK
        string name
        date birth_date
        timestamp created_at
        timestamp updated_at
    }
    BOOKS {
        bigint id PK
        string sku UK
        string title
        string publisher
        string dimensions
        integer stock
        timestamp created_at
        timestamp updated_at
    }
    BORROWINGS {
        bigint id PK
        string borrow_number UK
        string return_number UK
        bigint member_id FK
        bigint book_id FK
        date borrow_date
        date return_date
        string status
        timestamp created_at
        timestamp updated_at
    }

    MEMBERS ||--o{ BORROWINGS : "has"
    BOOKS ||--o{ BORROWINGS : "is borrowed in"
```

### Table Descriptions

- **users**: Application users (admin/staff) with login credentials.
- **members**: Library members with unique membership numbers.
- **books**: Catalog of books including stock management.
- **borrowings**: Tracks borrowing and return transactions, linking members and books.

## Usage

### Master Menu

1. **Members**: Add, edit, delete library members
2. **Books**: Manage book inventory with stock tracking

### Transaction Menu

1. **Borrowings**: Create new borrowing records (automatically reduces book stock)
2. **Returns**: Process book returns (automatically increases book stock)

### Dashboard

View statistics and weekly borrowing trends with interactive bar charts.

## Project Structure

```
library-app/
├── app/
│   ├── Http/Controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── MemberController.php
│   │   ├── BookController.php
│   │   ├── BorrowingController.php
│   │   └── ReturnController.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Member.php
│   │   ├── Book.php
│   │   └── Borrowing.php
│   └── Providers/
├── config/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/views/
│   ├── layouts/
│   ├── auth/
│   ├── dashboard/
│   ├── members/
│   ├── books/
│   ├── borrowings/
│   └── returns/
└── routes/
```

## License

The Laravel framework is open-sourced software licensed under the MIT license.
