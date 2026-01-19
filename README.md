# TrackMySubs 🚀

TrackMySubs is a premium subscription tracking dashboard designed to help users manage their recurring expenses, visualize spending habits, and receive timely email reminders before renewals.

Built with a Notion-inspired "Dark Premium" aesthetic, it focuses on usability, speed, and beautiful data visualization.

---

## ✨ Features

- **📊 Interactive Dashboard**: Visual summary of monthly costs, top spenders, and upcoming renewals.
- **🔔 Smart Reminders**: Automated email notifications sent 7 days, 3 days, and 1 day before renewal.
- **🎨 Premium UI**: A "Lost in Space" dark theme with neon emerald accents, glassmorphism effects, and smooth transitions.
- **⚡ Side Peek Experience**: Click any subscription to open a Notion-style side panel for quick edits.
- **🎛️ Custom Properties**: Add dynamic fields (e.g., "Shared with", "Usage") to any subscription on the fly.
- **💸 Multi-Currency Support**: Auto-converts all costs to your preferred base currency (e.g., EGP, USD).
- **📱 Mobile Ready**: Fully responsive design that works perfectly on phones and tablets.

---

## 🛠️ Tech Stack

- **Framework**: [Laravel 10](https://laravel.com/) (PHP)
- **Frontend**: [Blade Templates](https://laravel.com/docs/blade), [Alpine.js](https://alpinejs.dev/)
- **Styling**: [Tailwind CSS](https://tailwindcss.com/)
- **Database**: SQLite (for local dev) / MySQL (production ready)
- **Icons**: FontAwesome & Heroicons

---

## 🚀 Getting Started

### Prerequisites
- PHP 8.1 or higher
- Composer
- Node.js & NPM

### Installation

1.  **Clone the repository**
    ```bash
    git clone https://github.com/yourusername/trackmysubs.git
    cd trackmysubs
    ```

2.  **Install Dependencies**
    ```bash
    composer install
    npm install
    ```

3.  **Environment Setup**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4.  **Database Setup**
    ```bash
    touch database/database.sqlite
    php artisan migrate --seed
    ```
    *Note: The seeder creates an Admin user: `admin@webops.com` / `password`*

5.  **Build Assets**
    ```bash
    npm run build
    ```

6.  **Run Application**
    ```bash
    php artisan serve
    ```
    Visit `http://localhost:8000` in your browser.

---

## 📧 Email Testing (Simulation Mode)

By default, the application is configured to **simulate** email sending to avoid needing complex SMTP setup during development.

1.  Open `.env` and ensure:
    ```env
    MAIL_MAILER=log
    ```
2.  Trigger reminders manually:
    ```bash
    php artisan subscriptions:remind
    ```
3.  View the "sent" emails in the log file:
    ```bash
    tail -f storage/logs/laravel.log
    ```
    You will see the full HTML body of the email (including renewal dates and costs) printed there.

---

## 🛡️ Admin Access

- **Login**: `admin@webops.com`
- **Password**: `password` (or as set in seeder)
- **Features**:
    - Access to `/admin/users/create` to add new users.
    - Access to `/admin/logs` to view system activity and simulated emails.
