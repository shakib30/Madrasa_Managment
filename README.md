<div align="center">

# 🕌 Madrasa Management System

**একটি পূর্ণাঙ্গ মাদরাসা ম্যানেজমেন্ট সিস্টেম | A Complete Madrasa ERP built with Laravel**

[![Laravel](https://img.shields.io/badge/Laravel-10+-red?logo=laravel)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.1+-blue?logo=php)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-5.7+-orange?logo=mysql)](https://mysql.com)
[![License](https://img.shields.io/badge/License-MIT-green)](LICENSE)

</div>

---

An advanced, dynamic, and comprehensive Madrasa Management System built with the **Laravel** framework. This system is designed to streamline administrative tasks, student management, and staff recruitment with ease.

একটি আধুনিক, ডাইনামিক এবং পূর্ণাঙ্গ মাদরাসা ম্যানেজমেন্ট সিস্টেম যা **Laravel** ফ্রেমওয়ার্ক ব্যবহার করে তৈরি। এটি মাদরাসার প্রশাসনিক কাজ, শিক্ষার্থী ব্যবস্থাপনা এবং স্টাফ নিয়োগ প্রক্রিয়াকে সহজ ও গতিশীল করার জন্য ডিজাইন করা হয়েছে।

---

## 🌟 Key Features (প্রধান ফিচাসমূহ)

| Feature | বিবরণ |
|---|---|
| 🎓 **Student Management** | ছাত্র ভর্তি, প্রোফাইল, প্রমোশন |
| 👩‍🏫 **Staff Recruitment** | অনলাইন/অফলাইন আবেদন ও অনুমোদন |
| 📊 **Academic Management** | ক্লাস, পরীক্ষা, রেজাল্ট, রুটিন |
| 💰 **Finance Management** | ইনভয়েস, পেমেন্ট, বেতন ট্র্যাকিং |
| 🔑 **Password Management** | ছাত্র, অভিভাবক ও স্টাফ পাসওয়ার্ড রিসেট |
| 🔒 **Multi-role Access** | Admin, Teacher, Guardian, Student portals |
| ⚙️ **Dynamic Fields** | সিস্টেম সেটিং থেকে ফর্ম ফিল্ড কাস্টমাইজ |
| 🏨 **Hostel, Library, Transport** | সম্পূর্ণ মডিউল সমূহ |

---

## 🛠️ Technology Stack

- **Backend:** Laravel 10+ (PHP 8.1+)
- **Frontend:** Blade, Bootstrap 5, jQuery
- **Database:** MySQL 5.7+
- **Build Tools:** Composer, Vite

---

## 🚀 Installation Guide (ইন্সটলেশন নির্দেশিকা)

> **💡 Important:** This system includes a **built-in Web Installer** (ওয়েব ইন্সটলার)! You do **NOT** need to run any terminal commands manually. Just upload your files and visit your site — the installer will guide you through everything automatically.

---

### ✅ Method 1 — Shared Hosting (সহজতম পদ্ধতি)

**শেয়ারড হোস্টিং এ মাত্র ৩টি ধাপে সেটআপ করুন:**

#### ধাপ ১: ফাইল আপলোড

1. এই রিপোজিটরি থেকে **ZIP ডাউনলোড** করুন অথবা `git clone` করুন।
2. প্রজেক্টের সমস্ত ফাইল (ভেতরের সব কিছু সহ) **cPanel → File Manager** ব্যবহার করে আপনার `public_html` এ আপলোড করুন।
   > **গুরুত্বপূর্ণ:** `public` ফোল্ডারের **ভেতরের** সব ফাইল (`index.php`, `htaccess` ইত্যাদি) সরাসরি `public_html` এ নিয়ে আসুন। বাকি সব ফাইল (`app`, `config`, `routes` ইত্যাদি) আলাদাভাবে `public_html` এর পাশে একটি বড় ফোল্ডারে রাখুন।
   >
   > **অথবা সহজ পদ্ধতি:** হোস্টিং এ যদি সাব-ডোমেইন ব্যবহার করেন, তাহলে সেই ডোমেইনের `Document Root` সরাসরি প্রজেক্টের `public` ফোল্ডারে পয়েন্ট করে দিন।
3. `public/index.php` ফাইলটি ওপেন করুন এবং পাথ আপডেট করুন (যদি প্রয়োজন হয়):
   ```php
   // Before
   require __DIR__.'/../vendor/autoload.php';
   // After (প্রজেক্ট যদি public_html এর এক ফোল্ডার উপরে থাকে)
   require __DIR__.'/../../vendor/autoload.php';
   ```

#### ধাপ ২: ওয়েব ইন্সটলার চালান 🧙

আপনার ডোমেইনে ভিজিট করুন, ইন্সটলার উইজার্ড স্বয়ংক্রিয়ভাবে চালু হবে:

```
https://yourdomain.com/install
```

ইন্সটলার উইজার্ড স্বয়ংক্রিয়ভাবে নিম্নলিখিত কাজগুলো করে দেবে:
- ✅ PHP সার্ভার রিকোয়ারমেন্ট চেক করবে
- ✅ ফোল্ডার পারমিশন ভেরিফাই করবে
- ✅ `.env.example` থেকে `.env` ফাইল তৈরি করবে
- ✅ ডেটাবেস কানেকশন টেস্ট করবে
- ✅ `APP_KEY` অটো জেনারেট করবে
- ✅ সমস্ত টেবিল তৈরি করবে (`migrate --seed`)
- ✅ প্রথম Admin অ্যাকাউন্ট তৈরি করবে

#### ধাপ ৩: স্টোরেজ লিংক ✅

ইন্সটলেশন সম্পন্ন হওয়ার পর একবার এই URL ভিজিট করুন (ছবি এবং ফাইল আপলোড কাজ করার জন্য):

```
https://yourdomain.com/storage-link
```

**সম্পন্ন! 🎉** এখন আপনার সাইট সম্পূর্ণ কার্যকর।

---

### ✅ Method 2 — Local Server (XAMPP / Laragon)

টার্মিনাল খুলুন এবং নিচের কমান্ডগুলো একে একে রান করুন:

```bash
# ১. ক্লোন করুন
git clone https://github.com/shakib30/Madrasa_Managment.git
cd Madrasa_Managment

# ২. ডিপেন্ডেন্সি ইন্সটল করুন
composer install
npm install && npm run build

# ৩. এনভায়রনমেন্ট কনফিগ করুন
cp .env.example .env
php artisan key:generate

# ৪. .env ফাইলে ডেটাবেস তথ্য দিন (DB_DATABASE, DB_USERNAME, DB_PASSWORD)

# ৫. ডেটাবেস সেটআপ করুন
php artisan migrate --seed

# ৬. সার্ভার চালু করুন
php artisan serve
```

এখন ব্রাউজারে যান: **http://127.0.0.1:8000**

---

### ✅ Method 3 — VPS / Cloud Server (Ubuntu + Nginx)

```bash
# ১. সার্ভারে প্রজেক্ট নামান
cd /var/www
git clone https://github.com/shakib30/Madrasa_Managment.git
cd Madrasa_Managment
composer install --no-dev --optimize-autoloader

# ২. পারমিশন সেটআপ
sudo chown -R www-data:www-data .
sudo chmod -R 755 .
sudo chmod -R 775 storage bootstrap/cache

# ৩. এনভায়রনমেন্ট সেটআপ
cp .env.example .env
php artisan key:generate

# ৪. .env এ ডেটাবেস তথ্য দিন, তারপর মাইগ্রেশন
php artisan migrate --seed
php artisan storage:link
php artisan config:cache && php artisan route:cache
```

**Nginx Config (`/etc/nginx/sites-available/madrasa`):**

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /var/www/Madrasa_Managment/public;
    index index.php;
    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.ht { deny all; }
}
```

```bash
sudo ln -s /etc/nginx/sites-available/madrasa /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx
```

---

## ☕ Support & Donations (সমর্থন ও উপহার)

If this project has helped you, feel free to support our work!

যদি এই প্রজেক্টটি আপনার উপকারে আসে এবং সমর্থন করতে চান, নিচের আইডিতে পাঠাতে পারেন। আপনার সমর্থন আমাদের অনুপ্রাণিত করবে।

**Binance ID:** `129723692`

---

## 📞 Developer Contact (যোগাযোগ)

Developed and Maintained by **xShadowNull**.

- **GitHub:** [shakib30](https://github.com/shakib30)
- **Telegram:** [xShadowNull](https://t.me/xShadowNull)

---

© 2026 মাদরাসা ম্যানেজমেন্ট সিস্টেম | সর্বস্বত্ব সংরক্ষিত।
