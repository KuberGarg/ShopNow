ShopNow - Ready-to-run ZIP (Cart functionality only)

How to run (XAMPP / WAMP / LAMP):
1. Extract the 'shopnow.zip' into your webserver's www/public folder (e.g., C:/xampp/htdocs/shopnow or /var/www/html/shopnow).
2. Start Apache and MySQL.
3. Open phpMyAdmin (http://localhost/phpmyadmin) and import the SQL file: server/shopnow_db.sql
4. Ensure folder 'images' is under the project root and contains the sample images referenced in the HTML (or update filenames).
5. Visit http://localhost/shopnow/shop.html to view products and add to cart.
6. Cart page: http://localhost/shopnow/cart.html

Notes:
- DB credentials are set for XAMPP defaults (root / no password). To change, update server/config.php.
- This package includes simple add/get/remove cart endpoints (server/add_to_cart.php, server/get_cart.php, server/remove_from_cart.php).
- Session-based cart is used (no user login).
