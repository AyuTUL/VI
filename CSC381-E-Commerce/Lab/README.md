# E-Commerce Labs – PHP + MySQL for XAMPP

This bundle rewrites Labs 1, 2 and 3 from the supplied PDF using PHP, MySQL, HTML, CSS and JavaScript. Node.js is not required.

## Requirements
- XAMPP with Apache and MySQL
- PHP with PDO MySQL enabled (included in standard XAMPP)
- A browser and code editor

## Installation
1. Extract this ZIP.
2. Copy the three lab folders into your XAMPP `htdocs` directory. For this user's setup, that is likely `E:\Ayu\XAMPP\htdocs\`.
3. Open XAMPP Control Panel and start **Apache** and **MySQL**.
4. For each lab, import that folder's `schema.sql` in `http://localhost/phpmyadmin`.
5. Check `db.php` if your MySQL username/password is different from the default XAMPP values.
6. Open the corresponding URL:

   - `http://localhost/Lab-1-Add-to-Cart-Order-Management/`
   - `http://localhost/Lab-2-Signup-Login-Cart/`
   - `http://localhost/Lab-3-Interactive-Checkout/`

Run one lab at a time if desired; each uses its own database.

## What each lab does
- Lab 1: choose one of two products, enter signup details, and save user + order in one database transaction.
- Lab 2: register, log in using a PHP session, select a product, and save an order.
- Lab 3: three-step checkout form with JavaScript live validation and PHP/MySQL persistence.

## Corrections and safety improvements
- Uses PDO prepared statements instead of interpolating SQL values.
- Uses `password_hash()` and `password_verify()` for user passwords.
- Revalidates important form values on the PHP server.
- Lab 3 does not claim to verify or charge eSewa: the source PDF does not provide payment-gateway integration code.
- Lab 4 in the PDF is an analytics/report exercise, not a code lab, so it is not included as a PHP project.
