# CourtBook

- Full Name: [PUTRI SOFEA ADILA BINTI MOHD HIDEER]
- Student Reg. Number: [18DIT25F1044]
- Class: [DIT4D]

## Test accounts
## Project Description

CourtBook is a web-based sports court booking system developed using PHP, HTML, CSS and Bootstrap.

The system allows users to select sports courts, make bookings, calculate booking fees and manage their booking cart.

## System Features

1. User Login and Logout
2. Secure Password Verification
3. Login Lockout after 5 Failed Attempts
4. Session Timeout after 10 Minutes of Inactivity
5. Sports Court Listing
6. Booking Form and Input Validation
7. Automatic Booking Fee Calculation
8. 10% Discount for Bookings of 3 Hours or More
9. Shopping Cart Management
10. Cookie to Remember the Last Selected Court

## Technologies Used

- PHP
- HTML5
- CSS3
- Bootstrap 5.3.3
- JavaScript
- Laragon

## Test Accounts

The following accounts are provided for testing purposes only.

| Username | Password |
|---|---|
| admin | Admin@123 |
| student1 | Student@123 |
| student2 | Student@456 |

## Installation Instructions

1. Download or clone the CourtBook project from GitHub.
2. Place the project folder inside the Laragon `www` directory.
3. Start Apache using Laragon.
4. Open your web browser.
5. Navigate to:

   http://localhost/PW1_courtbook-18DIT25F1044/

6. Login using one of the test accounts provided above.

## Booking Rules

- Booking hours: 08:00 AM to 10:00 PM.
- Booking duration: 1 to 4 hours.
- Booking date cannot be in the past.
- A 10% discount is given for bookings of 3 hours or more.
- Booking cannot exceed the closing time.

## Security Features

- Passwords are verified using PHP password hashing.
- Session ID is regenerated after successful login.
- User session expires after 10 minutes of inactivity.
- Login is locked for 5 minutes after 5 failed attempts.
- Logout destroys the active session.

## Project Repository

GitHub Repository: [https://github.com/putrysof/PW1_courtbook-18DIT25F1044.git]