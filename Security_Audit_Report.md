# 🛡️ সাইবার সিকিউরিটি অডিট রিপোর্ট - Madrasa Management System

**তারিখ:** 06 March 2026

## 📋 এক্সিকিউটিভ সামারি
এই রিপোর্টে আপনার প্রদান করা "Madrasa Management System" সোর্স কোডের একটি বিস্তারিত সিকিউরিটি অডিট রিপোর্ট তুলে ধরা হয়েছে। প্রথম ধাপের অডিটের পর, স্ক্যানিং এবং ম্যানুয়ালি গভীরতর এনালাইসিস সম্পন্ন করা হয়েছে। বেশ কিছু ঝুঁকিপূর্ণ জায়গা চিহ্নিত করে সেগুলো কোডেই সরাসরি ফিক্স (Patch) করে দেয়া হয়েছে।

## 🔍 প্রাপ্ত দুর্বলতা (Vulnerabilities Found) ও তার সমাধান:

### 1️⃣ Broken Access Control (CRITICAL) - [✅ FIXED]
- **সমস্যা:** `routes/web.php` ফাইলে Guardian প্যানেলের অধিকাংশ রাউট (যেমন: `/exam-results`, `/attendance`, `/financials`, `/leave-apply`) `auth:guardian` মিডলওয়্যারের বাইরে ছিল। এর ফলে যেকোনো আনঅথোরাইজড ইউজার এই পেজগুলোতে এক্সেস নিতে পারতো।
- **সমাধান:** সবগুলো সেনসিটিভ রাউটকে `Route::middleware('auth:guardian')->group(...)` এর ভেতরে নিয়ে আসা হয়েছে।

### 2️⃣ Insecure Direct Object Reference (IDOR) (HIGH) - [✅ FIXED]
- **সমস্যা:** `GuardianController` এর `applyLeave()` ফাংশনে আবেদন করার সময় `student_id` ভ্যালিডেশন করা হয়নি। এর ফলে একজন অভিভাবক অন্য অভিভাবকের শিক্ষার্থীর নামে ছুটির আবেদন করতে পারতো।
- **সমাধান:** `applyLeave()` ফাংশনে শিক্ষার্থীর মালিকানা (Ownership Check) যাচাই করার কোড যুক্ত করা হয়েছে:
  `$student = Student::where('id', $request->student_id)->where('guardian_id', Auth::guard('guardian')->id())->firstOrFail();`

### 3️⃣ Information Exposure / APP_DEBUG Enabled (HIGH) - [✅ SECURED]
- **সমস্যা:** প্রোডাকশন পরিবেশে `APP_DEBUG=true` থাকলে তা অ্যাটাকারকে সিস্টেমের অনেক সেনসিটিভ তথ্য এবং ক্রিটিকাল সোর্স কোড দেখিয়ে দিতে পারে।
- **সমাধান:** `.env.example` ফাইলে `APP_DEBUG=false` সেট করা হয়েছে। প্রোডাকশন সার্ভারেও এটি যেন `false` থাকে, তা নিশ্চিত করতে হবে।

### 4️⃣ Mass Assignment Vulnerabilities (MEDIUM) - [✅ FIXED]
- **সমস্যা:** একাধিক মডেল (`StaffApplication`, `PromotionLog`, `LeaveApplication`, `Invoice`, `InvoiceItem`) তে `protected $guarded = [];` ব্যবহার করা হয়েছিল। এটি দূর্বল ভ্যালিডেশনের ক্ষেত্রে হ্যাকারদের ডেটাবেজে অতিরিক্ত আনঅথোরাইজড ডেটা ইনজেক্ট করতে সাহায্য করে।
- **সমাধান:** উল্লেখিত সবগুলো মডেলে `protected $guarded = ['id'];` করে দেয়া হয়েছে, যা মাস অ্যাটাক প্রতিরোধ করবে।

### 5️⃣ Cross-Site Scripting (XSS) (MEDIUM) - [✅ FIXED]
- **সমস্যা:** `dashboard.blade.php` ফাইলে Chart.js এর জন্য `{!! json_encode(...) !!}` ব্যবহার করা হয়েছিল, যা ব্রাউজারে XSS অ্যাটাকের ঝুঁকি তৈরি করে।
- **সমাধান:** নিরাপদ লারাভেল ডিরেক্টিভ `@json(...)` ব্যবহার করা হয়েছে। সিস্টেমের অন্যান্য জায়গায় `nl2br(e(...))` ব্যবহার করা হয়েছে, যা নিরাপদ।

### 6️⃣ SQL Injection (SQLi) (LOW/SAFE) - [✅ VERIFIED SAFE]
- **স্ক্যানিং রিপোর্ট:** কোডে `DB::raw` এবং `whereRaw` এর ব্যবহার চেক করা হয়েছে।
- **ফলাফল:** সমস্ত Raw Query তে হার্ডকোডেড অথবা সেফ (Safe/Bound) প্যারামিটার ব্যবহার করা হয়েছে। উদাহরণস্বরূপ, `CAST(roll_no AS UNSIGNED)`। ফলে SQL ইনজেকশনের ঝুঁকি নেই।

### 7️⃣ File Upload Vulnerabilities (LOW/SAFE) - [✅ VERIFIED SAFE]
- **স্ক্যানিং রিপোর্ট:** ইমেজ এবং ডক্যুমেন্ট আপলোডের লজিকগুলো (যেমন `GalleryController`, `StudentController`) গভীরভাবে এনালাইসিস করা হয়েছে।
- **ফলাফল:** ফাইল এক্সটেনশন ভ্যালিডেশন (`mimes:jpeg,png,jpg,pdf,gif`) রেস্ট্রিকটেড এবং নিরাপদ লারাভেল স্টোরেজ `->store('folder', 'public')` মেথড ব্যবহার করা হচ্ছে। কোন ম্যালিসিয়াস স্ক্রিপ্ট আপলোড হওয়ার সম্ভাবনা নেই। 
### 8️⃣ Authentication Failures (Rate Limiting) (MEDIUM) - [✅ FIXED]
- **সমস্যা:** Guardian এবং Student প্যানেলের লগিন রাউটে কোনো রেট লিমিটিং (Rate Limiting) ছিল না। এর ফলে ব্রুট-ফোর্স (Brute-Force) অ্যাটাক করে পাসওয়ার্ড বাইপাস করার ঝুঁকি ছিল।
- **সমাধান:** `routes/web.php` ফাইলে `login.submit` রাউটগুলোতে `throttle:5,1` মিডলওয়্যার যুক্ত করা হয়েছে, যা প্রতি মিনিটে সর্বোচ্চ ৫ বার লগিন চেষ্টার সুযোগ দিবে।

---

## 💡 ভবিষ্যৎ করণীয় (Recommendations for Future)
- **Admin Rate Limiting:** Guardian এবং Student প্যানেলে Rate Limiting যুক্ত করা হয়েছে। Admin লগিন-এ (Breeze/Jetstream) এটি ডিফল্টভাবে কাজ করছে কিনা তা একবার যাচাই করুন।
- **Two-Factor Authentication (2FA):** এডমিন প্যানেলে অতিরিক্ত নিরাপত্তার জন্য 2FA/OTP সিস্টেম চালু করার পরিকল্পনা করুন।
- **File Upload Limits:** সার্ভারের `php.ini` তে `upload_max_filesize` কন্ট্রোল করুন যাতে কেউ বিশাল ফাইল আপলোড করে সার্ভার ডাউন বা ডস (DoS) অ্যাটাক তৈরি করতে না পারে।

---
**Prepared By:** Antigravity (Cybersecurity AI Agent)
