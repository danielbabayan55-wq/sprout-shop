# Sprout: plant shop with admin dashboard

A practice project: an online plant shop built with PHP and MySQL.

The design follows the Sprout template (Wix) and was recreated as a learning exercise at DiGi School. Some demo images are loaded from the template site and are used for educational purposes only.

## Features

- Catalog pages: all products, plants, pots, subscriptions, sale and new arrivals
- Product page with color options and quantity selector, best sellers slider
- Sorting by newest, price and name, plus price and color filters
- Shopping cart: add, update, remove and checkout
- User registration, login, logout and an account page
- CSRF tokens in all POST forms and escaped output
- Admin panel: add, edit and delete products with image upload (admins only)
- Admin dashboard: visitors today, online now, page views, top pages, hourly chart and user status, based on a `visits` table

## Tech stack

- **Backend:** PHP (PDO), MySQL
- **Frontend:** HTML5, CSS3, JavaScript
- **Tools:** Git, GitHub, VS Code

## How to run locally

1. Install a local server with PHP and MySQL (for example OSPanel or XAMPP).
2. Copy the project folder into the server's web directory.
3. In phpMyAdmin, create a database and import `database.sql`.
4. Enter the database settings in the project's configuration file.
5. Open the project in the browser. To use the admin panel, set a user's `role` to `admin` in the `users` table.

## Author

Daniel Babayan, junior PHP developer from Yerevan, Armenia.

GitHub: [danielbabayan55-wq](https://github.com/danielbabayan55-wq)
