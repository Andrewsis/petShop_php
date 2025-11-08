# 🐾 PetShop Project

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)

An educational project of a modern online pet store, built with **native PHP** without relying on frameworks.
The project implements core e-commerce functionalities: from browsing a catalog with advanced filters to managing a shopping cart and user authentication.

---

## 🖼️ Functional Demonstration

### 🏠 Home Page & Catalog
Dynamic product rendering from the database. Features a complex filtering system allowing simultaneous search by name, category selection, price range adjustments, and filtering for on-sale items.

![Catalog](screenshots/homePage.png)

### 📄 Product Page
Detailed view for individual products. Displays high-quality images, descriptions, specifications, and dynamic price formatting (showing old vs. new price for sale items).

![Product Page](screenshots/productPage.png)

### 🛒 Smart Cart
Session-based shopping cart. Users can add items, remove them individually, or clear the entire cart. A dynamic badge in the header updates in real-time to show the current item count.

![Cart](screenshots/cart.png)

### 📝 User Registration
Secure account creation form with input validation. Ensures unique email addresses and provides immediate feedback to the user upon success or error.

![Registration](screenshots/registration.png)

### 🔐 Personal Account
Full authentication system. Passwords are securely hashed and stored using `password_hash` and verified with `password_verify`.

![Account](screenshots/account.png)

---

## ✨ Key Features

* **MVC-like Structure:** Clear separation of business logic (PHP) from presentation (HTML/CSS).
* **Security:** extensive use of PDO prepared statements to prevent SQL injection attacks.
* **Dynamic UI:** Active navigation states, responsive layout using CSS Grid/Flexbox, and interactive elements.
* **Modern Standards:** Written using clean, up-to-date PHP 7.4+ practices.

---

## 🛠️ Technologies

* **Backend:** PHP (Native, Sessions, PDO)
* **Database:** MySQL
* **Frontend:** HTML5, CSS3 (Custom Properties, Flexbox, CSS Grid), Font Awesome Icons
* **Environment:** XAMPP (or OpenServer), Git

---

## 🚀 How to Run Locally

1.  Clone the repository:
    ```bash
    git clone https://github.com/andrewsis/petshop-project.git
    ```
2.  Move the project files to your local server directory (e.g., `htdocs` in XAMPP).
3.  Import the database:
    * Create a new database named `petshop_db` in phpMyAdmin.
    * Import the provided `dump.sql` file.
4.  Configure the database connection in `db.php` if necessary (default user: `root`, no password).
5.  Done! Open `http://localhost/project` in your browser.

---
Designed & Developed with ❤️ by Andrewsis