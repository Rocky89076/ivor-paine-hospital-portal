# ivor-paine-hospital-portal
A secure, role-based clinical terminal built with PHP and SQL Server.
# Ivor Paine Memorial Hospital — Clinical Terminal

A secure, role-based hospital management dashboard built to bridge the gap between hospital administration and patient transparency. 

## Features
* **Role-Based Access Control (RBAC):** Secure login routing for Administrators and Patients using PHP Sessions.
* **Smart Auto-Provisioning:** Automatically generates secure user accounts and hashes passwords for new patients added to the clinical registry.
* **Premium UI/UX:** Utilizes a Glassmorphism design system, CSS-animated medical icons, and zero-dependency Vanilla JS toast notifications.
* **Dark/Light Mode:** Integrated theme toggling with `localStorage` persistence and FOUC (Flash of Unstyled Content) prevention.
* **Real-time Data Tables:** Client-side JavaScript searching and natural-alphabetical sorting for instantaneous data filtering without server lag.
* **Medical History Timeline:** Complex relational SQL queries stitch together treatment codes and complaints to generate a human-readable, chronological patient timeline.

## Tech Stack
* **Frontend:** Vanilla HTML5, CSS3, JavaScript
* **Backend:** PHP 8+ (Object-Oriented Database Wrapper)
* **Database:** Microsoft SQL Server (sqlsrv driver)

## Setup Instructions
1. Clone or download this repository.
2. Ensure you have XAMPP installed along with the Microsoft SQL Server Drivers for PHP (`sqlsrv`).
3. Open SQL Server Management Studio (SSMS) and run the `database_setup.sql` script to generate the `IvorPaineDB` database and populate the tables.
4. Place the project folder into your `C:\xampp\htdocs\` directory.
5. Navigate to `http://localhost/hospital_project/setup_users.php` in your browser to initialize the security layer.
6. Log in via `login.php` using the default admin credentials (`admin` / `password123`) or any generated Patient ID.
