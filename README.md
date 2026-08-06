# Gems Bazar

A simple PHP and MySQL based e-commerce web application for buying gemstones and dry fruits. The project provides customer registration, product browsing, shopping cart management, and an admin panel for managing the store.

---

## Features

### Customer

* User registration with profile image upload
* User login and authentication
* Browse gemstone products
* Browse raw gemstones
* Browse dry fruits
* Add products to shopping cart
* Update cart quantity
* Remove items from cart
* Contact page

### Administrator

* Admin login
* Product management
* Update product information
* Manage uploaded product images

---

## Technologies Used

* PHP
* MySQL
* HTML5
* CSS3
* JavaScript
* Font Awesome
* Google Fonts

---

## Project Structure

```
Gems-Bazar/
│
├── admin_login.php          # Administrator login
├── register.php             # User registration
├── login.php                # User login
├── shoppingcart.php         # Shopping cart
├── contact.html             # Contact page
├── dbcon.php                # Database connection
│
├── css/
│   ├── style.css
│   └── design.css
│
├── images/
│   ├── gems/
│   ├── Raw Gems/
│   ├── dfruit/
│   └── ...
│
├── uploaded_img/
│
└── fontawesome/
```

---

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/nawazpatana/Gems-Bazar.git
```

or download the ZIP file and extract it.

---

### 2. Install XAMPP

Download and install XAMPP from:

[https://www.apachefriends.org/](https://www.apachefriends.org/)

---

### 3. Move the project

Copy the project folder into:

```
xampp/htdocs/
```

Example:

```
xampp/htdocs/Gems-Bazar
```

---

### 4. Create the Database

1. Open **phpMyAdmin**
2. Create a new database

```
gems_bazar
```

3. Import the provided SQL file (if included).

---

### 5. Configure Database Connection

Open

```
dbcon.php
```

Update the credentials:

```php
$host = "localhost";
$user = "root";
$password = "";
$database = "gems_bazar";
```

---

### 6. Start Apache and MySQL

Open XAMPP Control Panel.

Start:

* Apache
* MySQL

---

### 7. Run the Project

Open your browser and visit:

```
http://localhost/Gems-Bazar/
```

or

```
http://localhost/Gems-Bazar/indext.php
```

---

## Main Modules

### User Authentication

* Register
* Login
* Profile image upload

### Product Catalog

* Gemstones
* Raw gemstones
* Dry fruits

### Shopping Cart

* Add products
* Update quantity
* Delete products
* Clear cart

### Admin Panel

* Secure administrator login
* Product management
* Product updates

---

## Screenshots

### Home Page
![Home Page](images/home.png)

### Latest Gemstones
![Latest Gemstones](images/latest-gemstones.png)

### Product Categories
![Raw Gems](images/raw-gems.png)

![Cutting Gems](images/cutting-gems.png)

![Dry Fruits](images/dry-fruits.png)

### Login
![Login](images/login.png)

### Registration
![Sign Up](images/signup.png)

### Contact Us
![Contact](images/contact.png)

### Admin Dashboard
![Admin](images/admin-dashboard.png)

### Shopping Cart
![Cart](images/cart.png)

### Checkout
![Checkout](images/order.png)

### Online Payment
![Payment](images/payment.png)
```

---

## Future Improvements

* Password hashing using `password_hash()`
* Prepared SQL statements to prevent SQL injection
* Order management
* Online payment integration
* Product search and filtering
* Wishlist
* Customer reviews and ratings
* Responsive UI improvements
* Email verification
* Order history
* Inventory management

---

## Known Limitations

* Passwords are stored using MD5, which is no longer considered secure.
* SQL queries are written without prepared statements.
* No payment gateway integration.
* No order checkout workflow.
* Limited input validation.

---

## Author

**Nawazish Hussain**

MS Big Data Analytics and AI

Novosibirsk State University, Russia

GitHub: *(https://github.com/nawazpatana)*

---

## License

This project is developed for educational and learning purposes. Feel free to use and modify it for academic or personal projects.
