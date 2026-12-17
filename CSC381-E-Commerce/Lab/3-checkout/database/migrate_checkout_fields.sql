-- Run once on existing installations after selecting the 3-checkout database.
ALTER TABLE orders
    ADD COLUMN billing_address VARCHAR(255) NULL AFTER delivery_address,
    ADD COLUMN email_signature VARCHAR(100) NULL AFTER billing_address;
