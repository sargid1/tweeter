Laravel Microblogging Platform

A full-stack microblogging application built with Laravel, PHP, MySQL, and RESTful JSON APIs. The backend follows a modular Controller-Service architecture designed for asynchronous frontend interactions via AJAX.


Key Backend Features

• Multi-Provider Authentication: Supports standard email/password signup as well as Google and Facebook OAuth via Laravel Socialite, with account-linking logic to prevent duplicate email conflicts.

• Asynchronous Feed & Interactions: RESTful endpoints power real-time post creation, commenting, and like toggling using standardized JSON responses and HTTP status codes.

• Optimized Feed Queries: Fetches active posts with eager-loaded user details, aggregated like counts, and per-user is_liked status flags using limit/offset pagination.

• Profile & Media Management: Allows users to update profile details without being overwritten by subsequent OAuth logins, alongside validated local storage handling for user avatars and post images.


Architecture & Tech Stack

• Backend: PHP 8.x, Laravel

• Database: MySQL (Normalized schema with foreign key constraints)

• Authentication: Laravel Auth (Session-based) & Laravel Socialite (Google, Facebook)

• Frontend Integration: Blade templates, Tailwind CSS, jQuery/AJAX

Local Setup

1. Clone the repository

bash
git clone [https://github.com/sargid1/tweeter.git](https://github.com/sargid1/tweeter.git)
cd your-repo-name
Use code with caution.

2. Install PHP dependencies

bash
composer install
Use code with caution.

3. Configure environment variables

bash
cp .env.example .env
php artisan key:generate
Use code with caution.
Update .env with your MySQL credentials, GOOGLE_CLIENT_ID/SECRET, and FACEBOOK_CLIENT_ID/SECRET.

4. Run migrations and link storage

bash
php artisan migrate
php artisan storage:link
Use code with caution.

5. Start the local server

bash
php artisan serve
Use code with caution.
