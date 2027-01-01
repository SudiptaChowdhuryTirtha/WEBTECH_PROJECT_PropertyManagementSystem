# Property Management System

A web application for listing rental homes and arranging visits to them. Owners publish their listings, renters search and request visits, and an administrator approves or rejects those requests.

Course project for **CSC 3215: Web Technologies**, Fall 2026-27, Section Z, Group 02, American International University-Bangladesh (AIUB).

## Project Report

[Read the full project report (PDF)](Final_Project_Report.pdf)

## Features

**Visitors**
- View available homes on the home page
- Search by area or name, property type and maximum rent, with live results
- Register as a renter or an owner

**Renters**
- Search properties and filter by budget (the last budget is remembered)
- Save and remove favorites
- Book a visit by date and time slot, with duplicate bookings blocked
- Track requests as Pending, Approved or Rejected

**Owners**
- Add, edit and delete their own properties
- View a dashboard of their listings

**Admin**
- Manage all properties and mark listings as new
- Approve or reject visit requests
- View and remove user accounts

## Built With

- HTML, CSS, JavaScript (Fetch API and JSON)
- PHP 8 with PDO, following the MVC pattern
- MySQL / MariaDB
- XAMPP

## Getting Started

1. Install [XAMPP](https://www.apachefriends.org/download.html) (PHP 8.0 or later).
2. Clone the repository into the `htdocs` folder:

   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/SudiptaChowdhuryTirtha/WEBTECH_PROJECT_PropertyManagementSystem.git PropertyManagementSystem
   ```

3. Start **Apache** and **MySQL** from the XAMPP Control Panel.
4. Open <http://localhost/PropertyManagementSystem/>.

The database, tables and sample data are created automatically on the first visit.

If your MySQL port or password differs from the XAMPP default, create `config/db.local.php`:

```php
<?php
$port = 3307;
$pass = "your_password";
```

## Demo Accounts

| Role | Name | Password |
|---|---|---|
| Admin | `admin` | `admin` |
| Renter | `renter` | `renter123` |
| Owner | `owner` | `owner123` |

These are for local demonstration only.

## Project Structure

```
HOME/       Public home page and search
LOGIN/      Registration, login and logout
RENTER/     Renter panel
OWNER/      Owner panel
ADMIN/      Admin panel
config/     Database connection and shared validation
database/   SQL schema and sample data
```

Each module has an `index.php` router with `controllers/`, `models/` and `views/`.

## Database

Four tables: `users`, `properties`, `appointments` and `favorites`. Relationships are maintained in PHP; no foreign key constraints are declared.

## Security

- Passwords are stored as hashes
- Prepared statements protect against SQL injection
- Output is escaped to reduce cross-site scripting
- Role-based sessions protect each panel

## Known Limitations

- No CSRF protection
- The admin account uses a fixed, weak password
- No password change or profile management
- Images are added by path or link, not uploaded
- Owners cannot yet respond to visit requests

## Team

| Name | Role | Worked On |
|---|---|---|
| Sudipta Chowdhury Tirtha | Leader | Home, Registration, Login, shared config, database and documentation |
| Miftahul Jannat | Member | Renter panel |
| Md Ruhul Amin | Member | Admin panel |
| Rinko Rani Vadra | Member | Owner panel |
