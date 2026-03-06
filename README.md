# 📝 PHP Todo List CRUD

A simple **Todo List CRUD application** built with **PHP and MySQL**.  
This project was created as a study project to practice backend development concepts such as:

- CRUD operations
- SQL database interaction
- Prepared Statements
- Environment variables
- Basic project structure
- Git version control

The application allows users to manage tasks with priorities and mark them as completed.

---

# 🚀 Features

- Create new tasks
- Add descriptions to tasks
- Set task priority (High / Medium / Low)
- Edit task titles
- Delete tasks
- Mark tasks as completed
- View completed tasks separately
- Tooltip with task information
- Basic project organization
- Secure database queries using **Prepared Statements**

---

# 🛠 Technologies Used

- **PHP**
- **MySQL**
- **HTML**
- **CSS**
- **Git**

---

# 📂 Project Structure
crud_todo_list
│
├── index.php # Main application interface
├── actions.php # Handles CRUD operations
├── db.php # Database connection
├── .env.example # Environment variables template
├── .gitignore # Ignored files
└── README.md

---

# ⚙️ Setup Instructions

## 1 Clone the repository
## 2 Navigate into the project
cd todo-crud
## 3 Create the environment file
Create a `.env` file based on `.env.example`.
Example:
DB_HOST=localhost
DB_USER=your_user
DB_PASS=your_password
DB_NAME=todo_database
## 4 Create the database
Example SQL:
CREATE DATABASE todo_database;
## 5 Create the tasks table
CREATE TABLE tasks (
id INT AUTO_INCREMENT PRIMARY KEY,
title VARCHAR(255) NOT NULL,
description TEXT,
priority ENUM('low','medium','high') DEFAULT 'low',
completed TINYINT(1) DEFAULT 0,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
## 6 Run the project

You can run it using:

- **XAMPP**
- **WAMP**
- **MAMP**
- PHP built-in server

Example:
php -S localhost:8000
Then open:
http://localhost:8000


# 📚 Learning Goals

This project was built to practice:

Backend development with PHP

Database manipulation with SQL

CRUD application design

Code organization

Secure database queries

Git workflow and commits


Lucas Borges

GitHub:
https://github.com/LucasBorgesCaitano