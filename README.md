# StockManager - Laravel 12 CRUD Application

Welcome to **StockManager**, a simple example CRUD (Create, Read, Update, Delete) application built with Laravel 12. This project serves as a comprehensive example for developers who want to master essential Laravel concepts while building a functional inventory management system.

---



https://github.com/user-attachments/assets/86b1517a-58cd-4442-81d0-bc5cb14b6a02



## Project Overview

This application demonstrates how to create a fully functional product management system using Laravel's core features combined with a clean and responsive Bootstrap 5 user interface. The project covers critical functionalities such as:

- **Product Listing** with pagination for efficient navigation through large datasets  
- **Image Upload** with server-side validation to ensure file integrity and security  
- **Search Functionality** for quick filtering of products by name or other attributes  
- **Soft Deletes and Restore System** enabling reversible deletions to prevent accidental data loss  
- **User-friendly UI** designed with Bootstrap 5 for responsiveness and accessibility  

---

## Technology Stack

- **Framework:** Laravel 12  
- **Frontend:** Bootstrap 5 & Blade Templating Engine  
- **Backend:** PHP 8+  
- **Database:** MySQL (or compatible relational database)  

---

## Key Features & Learning Outcomes

By exploring and interacting with this project, you will gain practical experience in:

- Initializing and configuring a Laravel project environment  
- Creating and running database migrations  
- Defining Eloquent models and relationships  
- Implementing form request validation to enforce data integrity  
- Handling secure file uploads and storage  
- Utilizing soft deletes and restoring data using Laravel’s built-in features  
- Building search filters using Eloquent query scopes  
- Designing and customizing a clean, responsive UI with Bootstrap 5  

---

## Getting Started: Step-by-Step Guide

Follow the instructions below to clone, configure, and run the StockManager project locally on your machine.

### 1. Prerequisites

Make sure you have the following installed:

- PHP 8.1 or higher  
- Composer  
- MySQL or any compatible relational database  
- Git  
- A web server (e.g., Apache, Nginx) or Laravel’s built-in development server  

### 2. Clone the Repository

Open your terminal or command prompt and run:

```bash
git clone https://github.com/AlexAlves96/StockManager.git
cd StockManager
```

### 3. Install Dependencies

Install PHP dependencies using Composer:

```bash
composer install
```

### 4. Configure Environment Variables

Copy the example environment file and generate a new application key:

```bash
cp .env.example .env
php artisan key:generate
```

Open the `.env` file and update your database connection settings accordingly:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

Make sure the database specified (`your_database_name`) exists in your MySQL server.

### 5. Run Migrations

Apply database migrations to create the necessary tables:

```bash
php artisan migrate
```

### 6. Serve the Application

Start Laravel’s development server:

```bash
php artisan serve
```

By default, the application will be accessible at:

```
http://localhost:8000
```

Open this URL in your browser to interact with the StockManager application.

---

## Application Usage

- **Add New Products:** Use the form to create new product entries with image uploads.  
- **View Products:** Browse products with pagination controls for ease of navigation.  
- **Edit Products:** Update existing product information seamlessly.  
- **Soft Delete:** Remove products without permanently deleting them, allowing restoration later.  
- **Search:** Utilize the search bar to filter products by name or other attributes.


**Thank you for checking out StockManager!**
