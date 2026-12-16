# Lab 3 – Interactive Checkout Form with JavaScript Validation (PHP + MySQL)

1. Start Apache and MySQL in XAMPP.
2. Import `schema.sql` using phpMyAdmin.
3. Copy this folder into XAMPP's `htdocs` directory.
4. Check MySQL settings in `db.php`.
5. Open `http://localhost/Lab-3-Interactive-Checkout/`.

The checkout uses JavaScript for real-time, three-step validation and sends the final details to `save_checkout.php`, which validates again and inserts them into MySQL.

**Payment limitation:** The handwritten lab asks for an eSewa ID and describes it as verified, but the provided code has no eSewa API integration. This implementation validates and stores a 10-digit ID only; it does not verify an account or process a payment.
