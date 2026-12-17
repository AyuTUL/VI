# ecom lab

Three independent labs. PHP + MySQL on XAMPP.

## Run
1. XAMPP Control Panel: start Apache and MySQL.
2. Copy the `ecom lab` folder into XAMPP `htdocs`.
3. Open http://localhost/phpmyadmin, tab Import, choose the lab `database/setup.sql`, run.
4. If MySQL user or password differ, edit `config/database.php` in that lab.
5. Open the URL.

| Lab | Database | URL |
|---|---|---|
| 1-add-to-cart | ecom_lab1 | http://localhost/ecom%20lab/1-add-to-cart/ |
| 2-user-login | ecom_lab2 | http://localhost/ecom%20lab/2-user-login/ |
| 3-checkout | ecom_lab3 | http://localhost/ecom%20lab/3-checkout/ |

Labs 2 and 3: register, then log in before using the cart. No guest cart (chosen on purpose, so no cart merge).

## Test Lab 3 rollback
In phpMyAdmin SQL tab for `ecom_lab3`:
```sql
RENAME TABLE order_items TO order_items_off;
```
Place an order. Expect "Order failed", cart still full, no new row in `orders`. Then:
```sql
RENAME TABLE order_items_off TO order_items;
```
