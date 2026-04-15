# GUVI Internship Project — Setup Guide

## Folder Structure
```
project/
├── assets/
├── css/
│   └── style.css
├── js/
│   ├── login.js
│   ├── profile.js
│   └── register.js
├── php/
│   ├── db.php
│   ├── login.php
│   ├── mongo.php
│   ├── profile.php
│   ├── redis.php
│   └── register.php
├── index.html
├── login.html
├── profile.html
├── register.html
└── mysql_setup.sql
```

---

## Step 1 — Requirements
Make sure these are installed:
- **PHP** 8.0+ with `mysqli`, `redis` extensions
- **MySQL** 5.7+ or 8.0+
- **MongoDB** 6.0+ and `mongodb` PHP extension
- **Redis** 6.0+
- **Composer** (for MongoDB PHP library)

---

## Step 2 — Install MongoDB PHP Library
```bash
composer require mongodb/mongodb
```
This creates a `vendor/` folder in the project root.

---

## Step 3 — MySQL Setup
```bash
mysql -u root -p < mysql_setup.sql
```
Or open MySQL Workbench and run `mysql_setup.sql`.

Then open `php/db.php` and update:
```php
define('DB_USER', 'your_mysql_username');
define('DB_PASS', 'your_mysql_password');
```

---

## Step 4 — MongoDB
MongoDB stores the profile details (age, dob, contact, address).
Make sure MongoDB is running on `localhost:27017`.
No extra setup needed — the `guvi_app` database and `profiles` collection
are created automatically on first registration.

---

## Step 5 — Redis
Redis stores session tokens (2-hour expiry).
Make sure Redis is running on `localhost:6379`.
If Redis has a password, uncomment the auth line in `php/redis.php`.

---

## Step 6 — Run the Project
Place the whole project folder inside your web server root:
- **XAMPP**: `C:/xampp/htdocs/project/`
- **WAMP**: `C:/wamp64/www/project/`
- **Linux Apache**: `/var/www/html/project/`

Then open: `http://localhost/project/`

---

## Flow
1. **Register** → saves email + hashed password in **MySQL**,
   creates empty profile doc in **MongoDB**
2. **Login** → verifies with **MySQL**, creates session token in **Redis**,
   stores token in browser **localStorage**
3. **Profile** → token validated via **Redis**, profile loaded/saved in **MongoDB**
4. **Logout** → deletes token from **Redis** and **localStorage**
