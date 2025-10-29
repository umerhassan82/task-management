# Laravel Task Manager

A **Task Management Web Application** built with Laravel and TailwindCSS.  

---

## Features

- Create, edit, delete tasks
- Assign tasks to projects
- Drag-and-drop task reordering (priority updates automatically)
- Add projects
- Clean TailwindCSS design
- Single-page interface for tasks and projects

---

## Requirements

- PHP >= 8.1  
- Composer  
- SQLite (or MySQL, optional)
- Added SQLite default incase not able to connect mySql

---

## Setup Instructions
1. **Clone the repository** or download zip

```bash
cd task-manager
composer install

php artisan migrate
php artisan serve

// run incase change anything in .env
php config:cache