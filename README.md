<div align="center">

# 🕌 Madrasa Management System

**একটি পূর্ণাঙ্গ মাদরাসা ম্যানেজমেন্ট সিস্টেম | A Complete Madrasa ERP built with Laravel**

[![Laravel](https://img.shields.io/badge/Laravel-10+-red?logo=laravel)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.1+-blue?logo=php)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-5.7+-orange?logo=mysql)](https://mysql.com)
[![License](https://img.shields.io/badge/License-MIT-green)](LICENSE)

</div>

An advanced, dynamic, and comprehensive Madrasa Management System built with the **Laravel** framework.

একটি আধুনিক, ডাইনামিক এবং পূর্ণাঙ্গ মাদরাসা ম্যানেজমেন্ট সিস্টেম যা **Laravel** ফ্রেমওয়ার্ক ব্যবহার করে তৈরি।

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
- **Build Tools:** Composer, Vite/npm

---

## ⚠️ গুরুত্বপূর্ণ: `vendor` ও `public/build` ফোল্ডার GitHub এ নেই!

GitHub এ নিচের ফোল্ডারগুলো ইচ্ছাকৃতভাবে রাখা হয়নি (`.gitignore` দ্বারা বাদ দেওয়া):

| ফোল্ডার | কী থাকে | কেন বাদ দেওয়া |
|---|---|---|
| `vendor/` | PHP library files (Composer) | অনেক বড়, প্রতিটি সার্ভারে আলাদাভাবে তৈরি হয় |
| `public/build/` | Compiled CSS/JS assets (Vite) | Build করার পর তৈরি হয় |
| `node_modules/` | JS packages (npm) | সার্ভারে দরকার নেই, শুধু build করতে লাগে |

**আপনার পরিবেশ অনুযায়ী নিচে সমাধান দেওয়া হয়েছে।**

---

## 🚀 Installation Guide (ইন্সটলেশন নির্দেশিকা)

> **💡 সুখবর:** এই সিস্টেমে **Built-in Web Installer** রয়েছে! ফাইল আপলোড করে `/install` ভিজিট করলেই ডেটাবেস সেটআপ, key generate, migration সব অটো হয়ে যাবে।

---

## 🌐 পরিস্থিতি ১: শেয়ারড হোস্টিং — টার্মিনাল নেই

শেয়ারড হোস্টিংয়ে সাধারণত SSH/Terminal থাকে না। এক্ষেত্রে **লোকাল পিসিতে** সব তৈরি করে আপলোড দিতে হবে।

### 📋 ধাপগুলো:

**ধাপ ১: লোকাল পিসিতে প্রজেক্ট ডাউনলোড করুন**
```bash
git clone https://github.com/shakib30/Madrasa_Managment.git
cd Madrasa_Managment
```

**ধাপ ২: `vendor` ফোল্ডার তৈরি করুন (Composer দিয়ে)**

লোকাল পিসিতে [Composer](https://getcomposer.org/download/) ইন্সটল থাকলে:
```bash
composer install --no-dev --optimize-autoloader
```
> এই কমান্ড চালালে `vendor/` ফোল্ডার তৈরি হবে।

**ধাপ ৩: CSS/JS Build করুন (npm দিয়ে)**

লোকাল পিসিতে [Node.js](https://nodejs.org/) ইন্সটল থাকলে:
```bash
npm install
npm run build
```
> এই কমান্ড চালালে `public/build/` ফোল্ডার তৈরি হবে।

**ধাপ ৪: হোস্টিংয়ে আপলোড করুন**

এখন সমস্ত ফাইল সহ (vendor ও public/build সহ) ZIP করুন এবং **cPanel → File Manager** দিয়ে আপলোড করুন।

ফোল্ডার স্ট্রাকচার যেভাবে রাখবেন:
```
public_html/
├── index.php          ← public/ ফোল্ডার থেকে নেওয়া
├── .htaccess          ← public/ ফোল্ডার থেকে নেওয়া
├── build/             ← public/build/ ফোল্ডার থেকে নেওয়া
└── madrasa/           ← বাকি সব ফাইল (app, vendor, config, ইত্যাদি)
    ├── app/
    ├── vendor/
    ├── config/
    └── ...
```

`public_html/index.php` ফাইলটি ওপেন করে পাথ ঠিক করুন:
```php
// এই দুটো লাইন আপডেট করুন:
require __DIR__.'/madrasa/vendor/autoload.php';
$app = require_once __DIR__.'/madrasa/bootstrap/app.php';
```

**ধাপ ৫: ওয়েব ইন্সটলার চালান**

ব্রাউজারে যান:
```
https://yourdomain.com/install
```
ইন্সটলার নিজেই `.env` তৈরি করবে, DB সেটআপ করবে, migrate করবে, Admin তৈরি করবে।

**ধাপ ৬: Storage Link**
```
https://yourdomain.com/storage-link
```

**✅ সম্পন্ন!**

---

## 💻 পরিস্থিতি ২: শেয়ারড হোস্টিং — টার্মিনাল/SSH আছে

SSH দিয়ে সার্ভারে ঢুকুন এবং নিচের কমান্ডগুলো রান করুন:

```bash
# ১. প্রজেক্ট ক্লোন করুন
cd ~/         # home directory তে যান
git clone https://github.com/shakib30/Madrasa_Managment.git
cd Madrasa_Managment

# ২. Composer দিয়ে vendor তৈরি করুন
composer install --no-dev --optimize-autoloader

# ৩. CSS/JS Build করুন (Node.js থাকলে)
npm install && npm run build
# যদি Node.js না থাকে, লোকাল পিসি থেকে public/build ফোল্ডার আপলোড করুন

# ৪. public ফোল্ডারকে public_html এ লিংক করুন
# Option A: Symlink (যদি হোস্টিং সাপোর্ট করে)
ln -s ~/Madrasa_Managment/public ~/public_html

# Option B: public_html কে Document Root হিসেবে সেট করুন cPanel এ
# cPanel → Domains → Document Root = ~/Madrasa_Managment/public
```

**ওয়েব ইন্সটলার দিয়ে বাকি সেটআপ:**
```
https://yourdomain.com/install
https://yourdomain.com/storage-link
```

---

## 🖥️ পরিস্থিতি ৩: VPS / Cloud Server (Ubuntu + Nginx)

পূর্ণ নিয়ন্ত্রণ আছে, সবচেয়ে সহজ পদ্ধতি:

```bash
# ১. সার্ভারে প্রজেক্ট নামান
cd /var/www
git clone https://github.com/shakib30/Madrasa_Managment.git
cd Madrasa_Managment

# ২. PHP dependencies ইন্সটল করুন (vendor/ তৈরি হবে)
composer install --no-dev --optimize-autoloader

# ৩. JS/CSS Build করুন (public/build/ তৈরি হবে)
npm install && npm run build
# Node.js ইন্সটল না থাকলে: apt install nodejs npm

# ৪. ফোল্ডার পারমিশন ঠিক করুন
sudo chown -R www-data:www-data .
sudo chmod -R 755 .
sudo chmod -R 775 storage bootstrap/cache

# ৫. Environment সেটআপ করুন
cp .env.example .env
php artisan key:generate

# ৬. .env ফাইলে ডেটাবেস তথ্য দিন, তারপর:
php artisan migrate --seed
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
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

## 🔄 নতুন আপডেট / মাইগ্রেশন হ্যান্ডেল করা

> সিস্টেম আপডেট হলে নতুন migration file রান করা দরকার হয়।

### পদ্ধতি ১ — টার্মিনাল সহ (VPS / Hosting with SSH)
```bash
git pull origin main
composer install --no-dev
npm run build       # যদি CSS/JS পরিবর্তন হয়
php artisan migrate
php artisan config:clear
php artisan cache:clear
```

### পদ্ধতি ২ — শেয়ারড হোস্টিং, টার্মিনাল নেই (phpMyAdmin)

**cPanel → phpMyAdmin → আপনার ডেটাবেস → SQL ট্যাব**

##### ✅ Staff Table Nullable Columns (v1.1+)
```sql
ALTER TABLE `staff`
  MODIFY `designation` VARCHAR(255) NULL DEFAULT NULL,
  MODIFY `phone` VARCHAR(255) NULL DEFAULT NULL,
  MODIFY `gender` VARCHAR(255) NULL DEFAULT NULL,
  MODIFY `date_of_birth` DATE NULL DEFAULT NULL,
  MODIFY `address` TEXT NULL DEFAULT NULL,
  MODIFY `nid` VARCHAR(255) NULL DEFAULT NULL,
  MODIFY `education` VARCHAR(255) NULL DEFAULT NULL,
  MODIFY `father_name` VARCHAR(255) NULL DEFAULT NULL,
  MODIFY `mother_name` VARCHAR(255) NULL DEFAULT NULL;
```

**Route Cache সমস্যা?** `bootstrap/cache/` এর `config.php` ও `routes.php` File Manager থেকে ডিলিট করুন।

### পদ্ধতি ৩ — PHP Script দিয়ে Migration (শেয়ারড হোস্টিং Advanced)

`public/` ফোল্ডারে `run_migrate.php` তৈরি করুন:
```php
<?php
// ⚠️ একবার ব্যবহার করুন, তারপর অবশ্যই ডিলিট করুন!
define('LARAVEL_START', microtime(true));
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->call('migrate', ['--force' => true]);
echo "✅ Migration done!<br>";
$kernel->call('db:seed', ['--force' => true]);
echo "✅ Seeding done!";
```

ব্রাউজারে ভিজিট করুন: `https://yourdomain.com/run_migrate.php`

> ⚠️ **কাজ শেষে অবশ্যই ফাইলটি ডিলিট করুন!**

---

## ☕ Support & Donations (সমর্থন ও উপহার)

If this project has helped you, feel free to support our work!

**Binance ID:** `129723692`

---

## 📞 Developer Contact (যোগাযোগ)

Developed and Maintained by **xShadowNull**.

- **GitHub:** [shakib30](https://github.com/shakib30)
- **Telegram:** [xShadowNull](https://t.me/xShadowNull)

---

© 2026 মাদরাসা ম্যানেজমেন্ট সিস্টেম | সর্বস্বত্ব সংরক্ষিত।
