📌 Activity Management System

A simple Laravel + Vue + Inertia.js CRUD application for managing CEAC activities with search and status filtering.

🚀 Features
Create, Read, Update, Delete (CRUD) Activities
Search activities (activity name / barangay)
Filter by status (Planned / Done)
Modal-based forms
Delete confirmation modal
Success notification modal

## 📁 Project Structure
app/<br/>
- Http/
- - Controllers/
- - - -ActivityController.php
- Models/
- - Activity.php

resources/
- js/
- - Pages/
- - - - Dashboard.vue
- - - - Layouts/
- - - - Components/

routes/
- web.php


 Installation

 1. Install Dependencies<br/>
    - composer install<br/>
    - npm install<br/>

2. Setup environment<br/>
   - cp .env.example .env<br/>
    - php artisan key:generate<br/>

3. Configure Database<br/>
    - DB_DATABASE=ceac_activity<br/>
    - DB_USERNAME=root<br/>
    - DB_PASSWORD=<br/>
   
5.  Run Migration<br/>
    - php artisan migrate<br/>
    
6.  Run application<br/>
    - php artisan serve<br/>
    - npm run dev<br/>

📊 Features Overview

## 🔐 Authentication Requirement

Before using the system, users must **register and log in** first.

- Only authenticated users can access the dashboard<br/>
- Guests will be redirected to the login page

✅ Activity CRUD<br/>
- Add new activity<br/>
- Edit existing activity<br/>
- Delete activity with confirmation<br/>
- Search
