# Willowbrook Clinic — Appointment Booking System

A full-stack hospital/clinic appointment booking platform where patients can browse doctors, book a time slot in real time using AJAX, and manage their appointments — with a complete admin panel for staff to manage doctors, schedules, and bookings.

## Screenshots

**Booking page — real-time slot selection**
![Booking appointment](screenshots/apponitment.png)

**Admin dashboard**
![Admin dashboard](screenshots/hospitaldashboard.jpeg)

**Admin login**
![Admin login](screenshots/hospitaladmin.png)

**Doctors listing**
![Doctors page](screenshots/hospitaldoctors.png)

**My Appointments**
![My appointments](screenshots/myappointments.png)

## Features

### Patient side
- 🏠 Home page with clinic intro and featured doctors
- 👩‍⚕️ Doctors page with live search and specialization filter (JavaScript)
- 📅 Book Appointment — select a doctor and date, available time slots load instantly via **AJAX**, already-booked slots are shown as taken
- 🔒 Prevents double-booking at the database level (unique constraint on doctor + date + time)
- 📱 My Appointments — look up bookings by phone number, cancel pending/confirmed ones

### Admin side
- 🔐 Secure login (hashed passwords)
- 📊 Dashboard with live stats — today's appointments, pending count, total bookings, doctors on staff
- 🩺 Add doctors and set their weekly availability (day, start/end time, slot length)
- 📋 View and manage all appointments, filter by status, update status (pending → confirmed → completed / cancelled)

## Built With

- **HTML5, CSS3, JavaScript** — frontend, AJAX slot fetching
- **PHP (PDO)** — backend logic, secure database queries
- **MySQL** — data storage

## How the Booking Flow Works

1. Patient selects a doctor and a date
2. JavaScript calls `get_slots.php` via `fetch()`, which checks the doctor's weekly schedule and existing bookings for that date
3. Available slots are rendered as buttons instantly, no page reload
4. Booked slots are grayed out and disabled
5. On submission, the database's unique constraint guarantees no two patients can book the same slot — even in a race condition

## Local Setup

```bash
git clone https://github.com/hirab24/clinic-system.git
```

1. Copy the `clinic-system` folder into your XAMPP `htdocs` directory
2. Create a MySQL database named `clinic_system`
3. Import `schema.sql` via phpMyAdmin's SQL tab
4. Visit `create_admin.php` once to create the default admin account, then delete that file
5. Log in at `/admin/login.php`, add a doctor, and set their weekly schedule
6. Visit `index.php` to see the site live

## Possible Improvements

- Email/SMS confirmation on booking
- Doctor-side login to view their own schedule
- Recurring schedule exceptions (holidays, time off)
- Patient accounts instead of phone-number lookup

## Author

**hirab24**
[GitHub Profile](https://github.com/hirab24)
