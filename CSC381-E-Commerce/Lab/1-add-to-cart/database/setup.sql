CREATE DATABASE IF NOT EXISTS `1-add-to-cart` CHARACTER
SET
    utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `1-add-to-cart`;

CREATE TABLE
    IF NOT EXISTS products (
        product_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(150) NOT NULL,
        description VARCHAR(255) NOT NULL,
        price DECIMAL(10, 2) NOT NULL CHECK (price >= 0),
        image VARCHAR(255) NOT NULL
    ) ENGINE = InnoDB;

CREATE TABLE
    IF NOT EXISTS carts (
        cart_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
    ) ENGINE = InnoDB;

CREATE TABLE
    IF NOT EXISTS cart_items (
        cart_id INT UNSIGNED NOT NULL,
        product_id INT UNSIGNED NOT NULL,
        quantity INT UNSIGNED NOT NULL CHECK (quantity > 0),
        PRIMARY KEY (cart_id, product_id),
        FOREIGN KEY (cart_id) REFERENCES carts (cart_id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products (product_id)
    ) ENGINE = InnoDB;

INSERT IGNORE INTO products (product_id, name, description, price, image)
VALUES
    (
        1,
        'Garganacl',
        'Many Pokemon gather around Garganacl, hoping to lick at its mineral-rich salt.',
        810.10,
        'garganacl.png'
    ),
    (
        2,
        'Kingambit',
        'Only a Bisharp that stands above all others in its vast army can evolve into Kingambit.',
        448.47,
        'kingambit.png'
    );
