# Laravel Junior Developer Test Project

This project is a Laravel-based application built as part of a Junior Laravel Developer technical assessment. It includes CRUD operations, authentication, role-based access control, and algorithmic problem-solving tasks.

---

## 🚀 Features

### ✅ Task 1: Product Management System (CRUD)

- Create Product
- Read/List Products
- Update Product
- Delete Product
- Fields:
    - Name
    - Price
    - Description
- Laravel validation implemented

---

### ✅ Task 2: Post System with User Roles

#### Roles:

- Admin
- Author

#### Functionality:

- Authors can:
    - Create posts
    - View only their own posts

- Admin can:
    - View all posts
    - Delete any post

#### Database Relationships:

- User hasMany Posts
- Post belongsTo User

---

### ✅ Task 3: Algorithm - Longest Substring Without Repeating Characters

- Implemented using Sliding Window technique
- Optimized solution (O(n))

Example:

Input: "abcabcbb"
Output: 3

---

### ✅ Task 4: Algorithm - Group Anagrams

- Implemented using HashMap + Sorting approach

Example:

Input: ["eat", "tea", "tan", "ate", "nat", "bat"]

Output:
[
["eat", "tea", "ate"],
["tan", "nat"],
["bat"]
]

---

## 🛠 Tech Stack

- Laravel (PHP Framework)
- MySQL
- Tailwind CSS
- PHP 8+
- Composer
- Node.js (for frontend assets)

---

## ⚙️ Installation & Setup

### 1. Clone Repository

```bash
git clone https://github.com/gohar-niazi/laravel-test.git
cd laravel-test
2. Install Dependencies
composer install
npm install
3. Setup Environment
cp .env.example .env
php artisan key:generate
4. Configure Database

Update .env file:

DB_DATABASE=your_database_name
DB_USERNAME=root
DB_PASSWORD=
5. Run Migrations
php artisan migrate
6. Run Project
php artisan serve
npm run dev
```
