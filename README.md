# Ninja Pizza - User-Specific Pizza Tracking App

A secure, responsive web application for tracking personal pizza recipes with user isolation. Each user can only view and manage their own pizza creations.

##  Features

Security First
Session-based user authentication (email-based)

SQL injection protection with prepared statements

XSS prevention with htmlspecialchars() on all outputs

Ownership verification on every database operation

CSRF protection (basic)

## Fully Responsive


Mobile-first design with Materialize CSS

Touch-friendly buttons (44px minimum)

iOS-specific optimizations

Adaptive grid system (mobile/tablet/desktop)

## User-Focused


No registration required (email as identifier)

Automatic session persistence

Personalized pizza collections

Intuitive navigation

## Data Safety

Each user only sees their own pizzas

Secure deletion with confirmation dialogs

Input validation on all forms

Professional error handling

## Architecture

pizza_order_app/
├── index.php              # Main page - displays user's pizzas
├── add.php               # Form to add new pizzas
├── details.php           # Detailed view of single pizza
├── config/
│   └── db_connect.php    # Database connection settings
├── templates/
│   ├── header.php        # Common header with navigation
│   ├── footer.php        # Common footer with scripts
│   ├── delete.php        # Pizza deletion handler
│   └── logout.php        # Session cleanup
└── img/
    └── pizza.svg         # Pizza icon for cards

## Quick Start

Prerequisites

PHP 7.4+ (8.0+ recommended)

MySQL 5.7+

Apache/Nginx web server

## Installation

1. Clone/Download the project:

git clone https://github.com/yourusername/ninja-pizza.git
cd ninja-pizza

2.Set up the database:

CREATE DATABASE ninja_pizza;
USE ninja_pizza;

CREATE TABLE pizzas (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    ingredients TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE USER 'ninjauser'@'localhost' IDENTIFIED BY 'ninjauser@xampp500';
GRANT ALL PRIVILEGES ON ninja_pizza.* TO 'ninjauser'@'localhost';
FLUSH PRIVILEGES;


3. Configure database connection:

config/db_connect.php:

$conn = mysqli_connect('localhost', 'ninjauser', 'ninjauser@xampp500', 'ninja_pizza');

4.Place files in web directory:

Copy all files to: C:\xampp\htdocs\ninja_pizza\ (Windows)
or /var/www/html/ninja_pizza/ (Linux)

5.Visit the application:

http://localhost/ninja_pizza/

## Usage Guide

For First-Time Users

Visit the home page

Click "Add a Pizza"

Enter your email and pizza details

Submit the form

Your email is now saved for this session

Add more pizzas as desired

## Managing Your Pizzas

View all pizzas: Home page shows all your creations

See details: Click "more info" on any pizza card

Delete pizzas: Click delete button (with confirmation)

Logout: Click logout to clear your session

## License

[MIT](https://choosealicense.com/licenses/mit/)"# Responseive-Pizza-Order-App" 
