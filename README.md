@'
# Ticket System — Setup & Test Guide

This is a CodeIgniter 4 ticket system. Follow these instructions to set up, import the SQL, configure email, and test notifications.

## Requirements
- PHP 7.4+ (PHP 8.x recommended)
- Composer
- MySQL / MariaDB
- Web server or `php spark serve`
- Optional: SMTP account (Gmail App Password or third‑party SMTP)

## Included files
- `ticket_system.sql` — schema + sample data
- `app/Config/Email.php` — SMTP config
- Notification code in:
  - `app/Controllers/User/Tickets.php`
  - `app/Controllers/Admin/Tickets.php`

## Quick setup
1. Install dependencies:

composer install

copy env .env

2.Edit .env: set app.baseURL = http://localhost:8080 and database settings.


mysql -u root -p
3.CREATE DATABASE ticket_system;
exit
mysql -u root -p ticket_system < [ticket_system.sql]

4.Configure DB in .env or app/Config/Database.php:

database.default.hostname = localhost
database.default.database = ticket_system
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi


5.Configure SMTP in app/Config/Email.php:
SMTPUser = your SMTP email (sender)
SMTPPass = app password or SMTP password
SMTPHost = smtp.gmail.com (or provider)
SMTPPort = 587
SMTPCrypto = 'tls'

6.Start server:
Open: http://localhost:8080


Test credentials (from SQL)
Admin: admin@test.com / password
Sample user: rutuujachavan@gmail.com / password
What to test (email flows)
Ticket created (user) → subject Ticket Created: [subject] to ticket owner.
Admin reply → subject New Reply on Ticket: [subject] to ticket owner.
Status change → subject Ticket Status Changed: [subject] to ticket owner.



Code locations
sendTicketCreatedEmail() — app/Controllers/User/Tickets.php
sendAdminReplyEmail(), sendStatusChangeEmail() — app/Controllers/Admin/Tickets.php