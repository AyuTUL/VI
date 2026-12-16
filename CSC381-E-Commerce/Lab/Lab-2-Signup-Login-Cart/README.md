# Lab 2 – E-Commerce Signup, Login & Add to Cart (PHP + MySQL)

1. Start Apache and MySQL in XAMPP.
2. Import `schema.sql` through `http://localhost/phpmyadmin`.
3. Put this folder in XAMPP's `htdocs` directory.
4. Edit `db.php` only if your MySQL username/password differs.
5. Open `http://localhost/Lab-2-Signup-Login-Cart/`.

Register a user, log in, select one of the two products and place an order. PHP sessions maintain the login. Passwords are hashed using `password_hash()` and checked using `password_verify()`.
