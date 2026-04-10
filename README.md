# 🐾 Pet Adoption Platform

A full-featured, modern pet adoption web application built with PHP, MySQL, and a custom CSS design system. Users can browse available pets, submit adoption applications, and manage their accounts — while admins get a powerful dashboard to manage listings and track orders.

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1?logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green)

---

## ✨ Features

### 🧑‍💻 User Features
- **Browse Pets** — View all available pets with images, descriptions, and adoption fees
- **Adopt a Pet** — Submit adoption applications directly from pet cards
- **Google Sign-In** — One-click registration and login via Google OAuth 2.0
- **Email Verification (OTP)** — Secure 6-digit code sent via SMTP during registration
- **Auto-Login** — Users are automatically logged in after successful registration
- **Toast Notifications** — Beautiful, non-intrusive feedback for all actions

### 🔐 Admin Features
- **Admin Dashboard** — Centralized order management panel
- **Order Tracking** — View all adoption applications with status badges (New, Completed, Cancelled)
- **Status Filters** — Filter orders by status with a dropdown selector
- **Live Search** — Instantly search across name, address, contact, and more
- **Column Sorting** — Click any table header to sort ascending/descending
- **Pet Management** — Add, update, and delete pet listings with image uploads
- **Account Settings** — Update admin credentials with password hashing

---

## 📁 Project Structure

```
pet/
├── .env                          # 🔒 Environment credentials (gitignored)
├── .env.example                  # 📋 Template for setup
├── .gitignore
├── README.md
│
├── config/
│   └── env.php                   # .env parser & env() helper
│
├── controllers/                  # Form processing (POST handlers)
│   ├── userlogin_process.php
│   ├── user_registration_process.php
│   ├── adminlogin_process.php
│   └── adminacc_process.php
│
├── partials/                     # Reusable UI components
│   ├── loginModal.php            # Admin login modal
│   ├── userlogin.php             # User login modal
│   └── user_registration_modal.php
│
├── includes/                     # Shared backend
│   ├── dbconn.php                # Database connection (reads .env)
│   ├── header.php                # Global navbar
│   ├── footer.php                # Footer + toast system + JS
│   ├── admin.php                 # Admin dashboard view
│   └── PHPMailer/                # SMTP library (standalone)
│
├── css/
│   └── main.css                  # Complete design system
│
├── js/                           # Client-side scripts
├── images/                       # Static assets
├── upload/                       # User-uploaded pet images
├── database/                     # SQL schema files
│
├── index.php                     # Homepage / Admin dashboard
├── available1.php                # Pet browsing page
├── about-us.php                  # About page
├── contacts.php                  # Contact page
├── verify_otp.php                # OTP verification screen
├── google_oauth.php              # Google OAuth callback
├── adminacc.php                  # Admin account settings
├── addcnp.php                    # Add new pet (admin)
└── update_cnp.php                # Update/delete pets (admin)
```

---

## 🚀 Getting Started

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) (Apache + MySQL + PHP 8.x)
- A Google account (for OAuth setup)
- A Gmail account with [App Passwords](https://myaccount.google.com/apppasswords) enabled

### 1. Clone the Repository
```bash
git clone https://github.com/YOUR_USERNAME/pet-adoption.git
```
Copy the project into your XAMPP `htdocs` folder:
```
C:\xampp\htdocs\pet\
```

### 2. Import the Database
1. Start XAMPP and open **phpMyAdmin** (`http://localhost/phpmyadmin`)
2. Create a new database called `petdb`
3. Import the SQL file from `database/petdb (2).sql`

### 3. Configure Environment Variables
```bash
cp .env.example .env
```
Open `.env` and fill in your credentials:
```env
# Database
DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=petdb

# Google OAuth (from https://console.cloud.google.com)
GOOGLE_CLIENT_ID=your_client_id_here
GOOGLE_CLIENT_SECRET=your_client_secret_here

# SMTP (Gmail App Password)
SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_USER=your_email@gmail.com
SMTP_PASS=your_16_char_app_password
SMTP_FROM_NAME=Pet Adoption Platform
```

### 4. Google OAuth Setup
1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project → Configure **OAuth consent screen** (External)
3. Go to **Credentials** → Create **OAuth client ID** (Web application)
4. Add authorized redirect URI: `http://localhost/pet/google_oauth.php`
5. Copy the **Client ID** and **Client Secret** into your `.env`

### 5. Gmail App Password Setup
1. Go to [Google Account Security](https://myaccount.google.com/security)
2. Enable **2-Step Verification**
3. Go to [App Passwords](https://myaccount.google.com/apppasswords)
4. Generate a new app password and paste it into `SMTP_PASS` in `.env`

### 6. Launch
1. Start Apache and MySQL in XAMPP
2. Open `http://localhost/pet/` in your browser

---

## 🔒 Security Features

| Feature | Implementation |
|---|---|
| Password Hashing | `password_hash()` + `password_verify()` (bcrypt) |
| SQL Injection Prevention | Prepared statements (`$con->prepare()`) throughout |
| Session Management | `session_destroy()` on logout, secure cookie handling |
| Credential Protection | `.env` file excluded from version control |
| XSS Prevention | `htmlspecialchars()` on all user-facing output |
| CSRF-safe Redirects | POST handlers redirect via `header()` + `exit()` |
| File Upload Security | Extension validation + unique filename generation |

---

## 🎨 Design System

The UI is built with a custom CSS design system in `css/main.css` using CSS variables:

```css
--primary: #FF6B6B;        /* Coral Red */
--secondary: #4ECDC4;      /* Teal */
--dark: #2F3542;           /* Charcoal */
--light: #F1F2F6;          /* Soft Gray */
--border-radius: 20px;     /* Rounded corners */
```

**Key UI Components:**
- Glassmorphic navbar with backdrop blur
- Custom-styled form controls and select dropdowns
- Modal system with overlay + scale animations
- Toast notification system (bottom-left, auto-dismiss)
- Responsive card grid with consistent image handling
- Custom webkit scrollbars inside modals

---

## 📸 Screenshots

> Add screenshots of your app here after deployment!

---

## 🛠 Tech Stack

- **Backend:** PHP 8.x, MySQL 5.7+
- **Frontend:** HTML5, Vanilla CSS, JavaScript
- **Auth:** Google OAuth 2.0, PHPMailer SMTP
- **Server:** Apache (XAMPP)
- **Icons:** Font Awesome 6.4

---

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

---

## 🤝 Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

---

Made with ❤️ for pets everywhere.
