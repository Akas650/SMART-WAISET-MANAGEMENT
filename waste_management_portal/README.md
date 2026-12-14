# CleanCity Waste Management Portal

A beginner-friendly PHP + MySQL waste reporting portal with citizen registration/login, waste reports, and an admin dashboard.

## Requirements
- XAMPP (Apache + PHP + MySQL)
- phpMyAdmin (included with XAMPP)
- A modern browser

## Setup
1. Extract `waste_management_portal.zip`.
2. Copy the `waste_management_portal` folder into `C:\xampp\htdocs\`.
3. Start **Apache** and **MySQL** from the XAMPP Control Panel.
4. Open `http://localhost/phpmyadmin`.
5. Choose **Import**, select `database.sql`, and click **Import**.
6. Check `config.php`. Default XAMPP settings are usually host `localhost`, user `root`, and blank password.
7. Open `http://localhost/waste_management_portal/`.
8. Register a citizen account and log in.
9. To create an admin, run this SQL in phpMyAdmin (replace the email):
   `UPDATE users SET role='admin' WHERE email='your-email@example.com';`
10. Log out and log in again. The admin dashboard will show all reports and allow status updates.
11. If the database was already set up, import the updated `database.sql` again to create any missing notifications or feedback tables. Existing tables and records are preserved.

## Features
- Responsive landing page and portal design
- Branded loading screen during page navigation and form submissions
- Live homepage graph of waste requests by status, refreshed every 30 seconds
- Short how-to video on the homepage covering account access, waste reports, pickup requests, and tracking
- Citizen registration and secure password hashing
- Login/logout using PHP sessions
- Submit waste reports with category, location, and description
- Submit pickup requests with a preferred date, waste type, pickup address, and instructions
- Show in-app notifications to citizens when pickup requests are received or their status changes
- Notify administrators in-app when a new pickup request is received
- Allow administrators to review all submitted citizen feedback
- Citizens can view their own reports and status
- Admin can view all reports and set Pending / In Progress / Completed
- Prepared SQL statements for database operations

## Important
This is a learning/demo project. Before public deployment, add CSRF protection, email verification, rate limiting, audit logs, secure HTTPS configuration, and stronger admin account provisioning. Do not use the default XAMPP database credentials on a public server.
