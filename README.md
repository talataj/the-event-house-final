# The Event House

## Project Overview

The Event House is a bilingual web-based event services booking
system that connects clients with local event service providers.

The platform supports photography, music, decoration, catering,
and event planning services.

## Technologies Used

- HTML5
- CSS3
- JavaScript
- PHP
- MySQL / MariaDB
- PDO
- XAMPP
- Git and GitHub

## User Roles

### Client
- Browse and search services.
- View professional profiles.
- Request, edit and cancel bookings.
- Track booking status.
- Rate and review completed services.
- Send messages and receive administration replies.
- Update personal information and password.

### Service Provider
- Add, edit and manage services.
- Upload service images.
- Accept or reject booking requests.
- View customer reviews.
- Update profile information and password.

### Administrator
- Manage users and services.
- Approve or reject submitted services.
- Manage website content.
- View and reply to contact messages.

## Main Features

- Role-based authentication.
- Password hashing.
- Booking conflict prevention.
- Service approval system.
- Service reapproval after provider updates.
- Arabic and English language support.
- Database-driven content.
- Dedicated dashboards for each user role.

## Database

Database name: event_house

The database contains seven tables:

- users
- services
- bookings
- reviews
- contact_messages
- contact_replies
- site_content

## Installation and Setup

1. Install XAMPP.
2. Start Apache and MySQL.
3. Copy the project folder into the htdocs directory.
4. Open phpMyAdmin at http://localhost/phpmyadmin.
5. Create a database named event_house.
6. Import the supplied event_house_final.sql file.
7. Verify the database connection settings in config.php.
8. Ensure uploads/services is writable by the web server.
9. Open the project in your browser:

http://localhost/the-event-house/

## Project Repository

https://github.com/talataj/the-event-house-final

## Academic Information

An-Najah National University
Computer Engineering Department
Web Programming Course
2026/2027

