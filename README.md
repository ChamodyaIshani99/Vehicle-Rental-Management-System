# DriveNow -- Vehicle Rental Management System

DriveNow is a web-based vehicle rental management system developed to
manage vehicle listings, customer accounts, and rental bookings.

## Features

### Customer

-   Register and log in.
-   Browse available vehicles and view vehicle information.
-   Submit vehicle rental booking requests with pickup and return dates.
-   View personal booking history and booking statuses.
-   Cancel pending bookings.
-   Update profile information and change passwords.

### Administrator

-   Access the administration area.
-   View dashboard summaries and recent bookings.
-   Add, edit, and delete vehicle records.
-   Upload vehicle images.
-   Approve or reject pending booking requests.
-   Mark approved bookings as completed after vehicle return.
-   View customer information and booking history.

## Technology Stack

-   **Frontend:** HTML, CSS, JavaScript
-   **Backend:** PHP
-   **Database:** MySQL / MariaDB
-   **Local development environment:** XAMPP
-   **Database administration:** phpMyAdmin

## Requirements

Install the following software before running the project:

1.  XAMPP with Apache, PHP, and MySQL/MariaDB.
2.  A modern web browser.
3.  phpMyAdmin (included with XAMPP).

## Installation and Setup

### 1. Copy the project

Copy the project folder into the XAMPP `htdocs` directory.

For example, if XAMPP is installed in `D:\xampp`, the project folder can
be placed at:

``` text
D:\xampp\htdocs\vehicle_rental
```

### 2. Start XAMPP services

Open the XAMPP Control Panel and start:

-   Apache
-   MySQL

This project was configured to use MySQL port **3307** in the local
development environment. If your database server uses a different port,
update the database connection in `config.php` accordingly.

### 3. Create the database

1.  Open `http://localhost/phpmyadmin`.
2.  Create a database named `vehicle_rental`.
3.  Select the `vehicle_rental` database.
4.  Open the **Import** tab.
5.  Import the project's clean database SQL file.

> Do not publish a database export containing real customer information,
> password hashes, or private records. Use a sanitized SQL file for
> sharing.

### 4. Configure the database connection

Open `config.php` and check the database connection settings.

Example local XAMPP configuration for the setup used during development:

``` php
$db = new mysqli('127.0.0.1', 'root', '', 'vehicle_rental', 3307);
$db->set_charset('utf8mb4');
```

Change the host, username, password, database name, or port if your
local environment uses different settings.

**Security note:** The example above is intended only for a local
development environment. Do not use a blank database password or the
root database account in a production deployment.

### 5. Open the application

Visit:

``` text
http://localhost/vehicle_rental/
```

## Database Structure

The database contains three main tables:

  -----------------------------------------------------------------------
  Table                               Description
  ----------------------------------- -----------------------------------
  `users`                             Stores customer and administrator
                                      account information.

  `vehicles`                          Stores vehicle details, pricing,
                                      image paths, and availability
                                      status.

  `bookings`                          Stores booking details, rental
                                      dates, total cost, and booking
                                      status.
  -----------------------------------------------------------------------

### Relationships

-   One user can have multiple bookings.
-   One vehicle can be associated with multiple bookings.
-   Each booking references one user and one vehicle.

The `bookings.user_id` field references `users.id`, and
`bookings.vehicle_id` references `vehicles.id`.

## Booking Statuses

  -----------------------------------------------------------------------
  Status                              Description
  ----------------------------------- -----------------------------------
  `pending`                           The booking request is waiting for
                                      administrator review.

  `approved`                          The administrator has approved the
                                      booking.

  `rejected`                          The administrator has rejected the
                                      booking.

  `cancelled`                         The booking has been cancelled.

  `completed`                         The rental has been marked as
                                      completed after vehicle return.
  -----------------------------------------------------------------------

## Security Features

The application includes the following security-related mechanisms:

-   Password hashing and password verification.
-   Session-based user authentication.
-   Role-based access control for administrator pages.
-   Prepared SQL statements through the database query helper.
-   CSRF token checks for protected form submissions.
-   Server-side validation for important form actions.

## Important Notes

-   Public registration should create customer accounts only.
    Administrator access should be assigned securely by an authorized
    administrator.
-   Vehicle availability and booking dates should be tested before using
    the application with real customers.
-   The project is configured for local development with XAMPP.
    Additional server configuration and security hardening are required
    before production deployment.
-   Features such as online payment processing, email/SMS notifications,
    and live vehicle tracking are not included in this README as
    implemented features.

## Testing

Test the main workflows before presenting or deploying the project:

-   Customer registration and login.
-   Invalid login attempts.
-   Vehicle creation, editing, deletion, and image upload.
-   Booking submission and booking status changes.
-   Pending booking cancellation.
-   Overlapping approved booking validation.
-   Customer booking history.
-   Administrator-only page access.
-   Logout and session protection.
-   Responsive layout on desktop and mobile screen sizes.

Record the actual result of each test. Do not mark a test as passed
unless it has been performed.

## Future Improvements

Possible future enhancements include:

-   Online payment gateway integration.
-   Email or SMS booking notifications.
-   Advanced vehicle search and filtering.
-   Booking reports and analytics.
-   Automated testing.
-   Further responsive design improvements.

## Author

**Project:** DriveNow -- Vehicle Rental Management System\
**Student Name:** \[Add your name\]\
**Institution:** \[Add your institution\]\
**Contact:** \[Add your contact or GitHub profile\]

------------------------------------------------------------------------

*This README describes the project based on the features and local
development setup documented for DriveNow. Update the setup instructions
if your project configuration changes.*
