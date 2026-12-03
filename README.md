# Fleet Maintenance Management System

A web-based Fleet Maintenance Management System built with Laravel to manage vehicles, maintenance records, technicians, and service parts efficiently. The system provides separate access for administrators and technicians, helping streamline fleet maintenance operations.

## System Architecture

![Fleet Maintenance System Architecture](https://github.com/user-attachments/assets/aed56e12-a47f-4d13-9f93-4b0c0b321da5)

## Features

- **Admin Management:** Manage technicians, service parts, and system operations.
- **Technician Management:** Create and manage technician accounts.
- **Vehicle Management:** Register and manage fleet vehicles.
- **Maintenance Records:** Create, track, and manage vehicle maintenance activities.
- **Service Parts Management:** Manage service parts required for maintenance.
- **Role-Based Access:** Separate access and functionalities for administrators and technicians.

## Tech Stack

- **Backend:** Laravel (PHP)
- **Frontend:** Blade, Tailwind CSS
- **Database:** MySQL
- **Development Tools:** Composer, Node.js, NPM, Git

## Installation and Setup

### 1. Clone the Repository

```bash
git clone https://github.com/savindufernando/fleet_maintenance.git
```

### 2. Navigate to the Project Directory

```bash
cd fleet_maintenance
```

### 3. Install Dependencies

Install PHP dependencies:

```bash
composer install
```

Install frontend dependencies:

```bash
npm install
```

### 4. Configure Environment Variables

Create your environment file by copying the example:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 5. Configure the Database

Open the `.env` file and configure your database connection.

For MySQL, update the following values:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fleet_maintenance
DB_USERNAME=root
DB_PASSWORD=
```

Create a MySQL database named `fleet_maintenance` before proceeding.

### 6. Run Database Migrations

Run the migrations to create the required database tables:

```bash
php artisan migrate
```

### 7. Seed the Database

Run the database seeder to generate the initial data:

```bash
php artisan db:seed
```

### 8. Build Frontend Assets

```bash
npm run build
```

### 9. Start the Development Server

```bash
php artisan serve
```

Access the application at:

http://127.0.0.1:8000

For frontend development with hot reloading, use:

```bash
npm run dev
```

## Default Login Credentials

### Administrator Account

| Field | Details |
|---|---|
| Email | admin@gmail.com |
| Password | 12345678 |
| Role | Administrator |

### Technician Account

| Field | Details |
|---|---|
| Email | tech1@gmail.com |
| Password | 12345678 |
| Role | Technician |

**Note:** These are development credentials. Change the default passwords before deploying the application to production.

## Getting Started

Follow these steps to explore the system after installation.

### Step 1: Login as Administrator

Log in using the default administrator credentials.

### Step 2: Create Technician Accounts

Navigate to the technician management section and create a technician account.

You can use the following sample technician credentials if they are available after database seeding:

- Email: `tech1@gmail.com`
- Password: `12345678`

### Step 3: Add Service Parts

As an administrator, navigate to the service parts management section and add the required service parts.

### Step 4: Login as a Technician

Log out from the administrator account and log in using the technician credentials.

### Step 5: Manage Fleet Operations

Once logged in as a technician, you can start managing fleet maintenance operations, including:

- Creating and managing vehicles.
- Creating maintenance records.
- Recording vehicle maintenance activities.
- Managing maintenance-related information.

## User Roles

| User Role | Responsibilities |
|---|---|
| Administrator | Manage technicians, service parts, and administrative operations. |
| Technician | Manage vehicles and maintenance records. |

## Repository

GitHub: https://github.com/savindufernando/fleet_maintenance

## Author

**Savindu Fernando**

GitHub: [@savindufernando](https://github.com/savindufernando)

---

**Fleet Maintenance Management System**  
Developed using Laravel and MySQL.
