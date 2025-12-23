# HappyToys
E-commerce Toy Store Website (PHP + MySQL)

🧸 HappyToys – E-Commerce Web Application

HappyToys is a full-stack e-commerce web application for a toys and kids store.
It allows users to browse products, manage a shopping cart, and authenticate securely, while admins can manage products through a backend interface.

This project was developed as part of CS 412: Web Application Development and demonstrates practical backend, database, and web development skills.

🚀 Features
👤 User Features

User registration and login

Secure session management

Browse toy products

View product details

Add/remove items from shopping cart

🛠️ Admin Features

Add new products

Edit existing products

Delete products

Manage product listings

🧑‍💻 Tech Stack

Frontend:

HTML

CSS

JavaScript

Backend:

PHP

Database:

MySQL

Version Control:

Git & GitHub

📁 Project Structure
HappyToys/
│
├── index.php              # Homepage
├── products.php           # Product listing
├── cart.php               # Shopping cart
├── login.php              # User login
├── register.php           # User registration
├── logout.php             # Logout
├── session.php            # Session handling
├── db.php                 # Database connection
│
├── admin_products.php     # Admin dashboard
├── add_product.php        # Add product
├── edit_product.php       # Edit product
├── delete_product.php     # Delete product
│
├── styles.css             # Styling
├── script.js              # Client-side logic
│
├── images/                # Images & media
│
├── create_tables.sql      # Database schema
├── insert_sample_data.sql # Sample data
│
└── README.md

🗄️ Database Setup

Create a MySQL database:

CREATE DATABASE happytoys;


Import tables:

SOURCE create_tables.sql;
SOURCE insert_sample_data.sql;


Update database credentials in db.php:

$host = "localhost";
$user = "root";
$password = "your_password";
$database = "happytoys";

▶️ How to Run the Project

Install XAMPP or WAMP

Move the project folder into:

htdocs/


Start Apache and MySQL

Open your browser and visit:

http://localhost/HappyToys/index.php

📌 Learning Outcomes

Built a full CRUD-based web application

Implemented authentication & session handling

Designed and connected a relational database

Applied real-world Git & GitHub workflows

Structured a professional, resume-ready project

🔮 Future Improvements

Payment gateway integration

Product search & filtering

User order history

Responsive mobile design

Password hashing & security enhancements

👩‍🎓 Author

Roqia Alirezaei
Computer Science Student