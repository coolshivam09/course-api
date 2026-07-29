# 🎓 Course API — E-Learning Platform Backend

A RESTful backend API for an online course / e-learning platform, built with **Laravel 12**. It powers course catalogues, student enrollment, reviews, blogs and testimonials, with token-based authentication and an integrated **Razorpay** payment flow.

## 🛠 Tech Stack

- **Laravel 12** (PHP 8.2)
- **Laravel Sanctum** — token-based API authentication
- **Razorpay** — online payments (order creation + verification)
- **Twilio SDK** — SMS / OTP notifications
- **Firebase** (kreait/laravel-firebase) — push notifications
- **Intervention Image** — image upload & optimization
- **MySQL**

## ✨ Features

- 🔐 **Authentication** — register & login with Sanctum tokens
- 📚 **Course catalogue** — browse courses, view details, filter by category
- 🎯 **Enrollment** — enroll in courses and view "My Courses"
- 💳 **Payments** — Razorpay order creation and server-side verification
- ⭐ **Reviews** — students can review the courses they've enrolled in
- 📝 **Blog & testimonials** — content endpoints for the marketing site
- 📊 **Dashboard** — authenticated user dashboard data
- 🖼️ **Image optimization** — thumbnails processed via Intervention Image

## 📡 API Endpoints

All routes are prefixed with `/api/v1`.

### Public

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/register` | Create an account |
| POST | `/login` | Log in — returns a Sanctum token |
| GET | `/courses` | List all courses |
| GET | `/courses/{id}` | Course details |
| GET | `/categories` | List categories |
| GET | `/blogs`, `/blogs/{id}` | Blog posts |
| GET | `/testimonials` | Testimonials |
| GET | `/about` | About page content |

### Protected (Bearer token)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/dashboard` | User dashboard |
| POST | `/courses` | Create a course |
| POST | `/enroll` | Enroll in a course |
| GET | `/my-courses` | Enrolled courses |
| POST | `/review` | Submit a review |
| POST | `/create-order` | Create a Razorpay order |
| POST | `/verify-payment` | Verify & record a payment |

## 🚀 Getting Started

### Prerequisites

- PHP 8.2+ and Composer
- MySQL
- Node.js (for asset build)

### Installation

```bash
git clone https://github.com/coolshivam09/course-api.git
cd course-api
composer install
cp .env.example .env
php artisan key:generate
```

Configure your `.env` (database, Razorpay keys, Twilio, Firebase), then:

```bash
php artisan migrate --seed
php artisan serve
```

The API runs at `http://localhost:8000/api/v1`.

## 🔑 Environment

Set these in `.env`: database credentials, `RAZORPAY_KEY` / `RAZORPAY_SECRET`, Twilio credentials, and your Firebase config.

## 📄 License

Released under the MIT License.
