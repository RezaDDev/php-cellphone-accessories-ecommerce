# 🚀 Project Name

> This project is my first project that I have created by following a php tutorial to undrstand how to create an ecommerce project using php,html and css with a little touch of js .

[![License](https://img.shields.io/badge/license-MIT-blue.svg)]()
[![Version](https://img.shields.io/badge/version-1.0.0-green.svg)]()

---

## 📋 Table of Contents

- [About](#about)
- [Features](#features)
- [Demo](#demo)
- [Installation](#installation)
- [Configuration](#configuration)
- [Usage](#usage)
- [Project Structure](#project-structure)
- [Roadmap](#roadmap)
- [Contributing](#contributing)
- [License](#license)
- [Contact](#contact)
- [فارسی (Persian)](#فارسی-persian)

---

## About

This application enables businesses to establish an online presence by creating and managing their own online stores. It provides businesses with the opportunity to showcase and sell their products or services to customers from different locations, expanding their market reach and improving accessibility for potential clients worldwide.
---

## Features

* ✅ Add, edit, and manage products
* ✅ Add and remove user accounts
* ✅ Create, edit, and delete product categories
* ✅ Secure user authentication (login/logout)
* ✅ Store and manage user and product information in a database
* ✅ Efficient product and category management system

---

## Demo

### Screenshot

![Screenshot](assets/screenshot.png)


## Installation

### Prerequisites

Before running the project, make sure you have:

- XAMPP installed
- PHP 8.0+ (or your required version)
- MySQL/MariaDB
- Apache Web Server

### Setup

1. Clone the repository into your XAMPP `htdocs` directory:

```bash
cd C:\xampp\htdocs
git clone https://github.com/yourusername/project-name.git
```

2. Start **Apache** and **MySQL** from the XAMPP Control Panel.

3. Create a database in phpMyAdmin.

4. Import the provided SQL file:

```text
database.sql
```

5. Configure the database connection inside:

```text
config/database.php
```

Example:

```php
<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "ecommerce";

$conn = mysqli_connect(
    $host,
    $user,
    $password,
    $database
);
```

---

## Running the Project

Open your browser and navigate to:

```text
http://localhost/project-name
```

Or:

```text
http://localhost/project-name/public
```

(depending on your project structure)

---

## Configuration

Update your database settings in:

```text
config/database.php
```

Example:

```php
$host = "localhost";
$user = "root";
$password = "";
$database = "ecommerce";
```

---

## Usage

### Admin Panel

```text
http://localhost/project-name/admin
```

### Customer Store

```text
http://localhost/project-name
```

Login using your admin credentials and begin managing products, orders, and customers.

---

## Project Structure

```text
```

---

## Roadmap

- [ ] Add authentication
- [ ] Add dark mode
- [ ] Add mobile support
- [ ] Add API integration

---

## Contributing

Contributions are welcome.

1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Submit a Pull Request

---

## License

Distributed under the MIT License.

---

## Contact

Name: Reza Dehghan

Email: reza22.dehg@gmail.com

GitHub: https://github.com/RezaDDev

---

# فارسی (Persian)

## درباره پروژه

توضیح کوتاهی درباره پروژه بنویسید.این برنامه به کسب‌وکارها امکان می‌دهد با ایجاد و مدیریت فروشگاه‌های آنلاین خود، حضور مؤثری در فضای دیجیتال داشته باشند. این سیستم به کسب‌وکارها فرصت می‌دهد تا محصولات یا خدمات خود را به مشتریان در مناطق مختلف معرفی و عرضه کنند، در نتیجه دامنه بازار خود را گسترش داده و دسترسی مشتریان بالقوه در سراسر جهان را به محصولات و خدماتشان افزایش دهند.

---

## امکانات

## ویژگی‌ها

* ✅ افزودن، ویرایش و مدیریت محصولات
* ✅ افزودن و حذف حساب‌های کاربری
* ✅ ایجاد، ویرایش و حذف دسته‌بندی‌های محصولات
* ✅ احراز هویت امن کاربران (ورود و خروج از سیستم)
* ✅ ذخیره‌سازی و مدیریت اطلاعات کاربران و محصولات در پایگاه داده
* ✅ سیستم کارآمد برای مدیریت محصولات و دسته‌بندی‌ها

---

## نصب

```bash
git clone https://github.com/yourusername/project-name.git
cd project-name
```

---

## اجرا



## مشارکت

از مشارکت شما استقبال می‌شود.

1. پروژه را Fork کنید.
2. یک Branch جدید ایجاد کنید.
3. تغییرات خود را Commit کنید.
4. Pull Request ارسال کنید.

---

## مجوز

این پروژه تحت مجوز MIT منتشر شده است.