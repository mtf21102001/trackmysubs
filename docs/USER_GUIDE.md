# TrackMySubs - User Guide 📖

Welcome to **TrackMySubs**, your personal command center for managing subscriptions. This guide will help you navigate the application and master your recurring expenses.

---

## 🏠 Dashboard Overview

The Dashboard is your landing page, offering an immediate snapshot of your financial health.

- **KPI Widgets**:
    - **Total Monthly Cost**: The sum of all your active subscriptions, converted to your base currency (e.g., EGP) and normalized to a monthly value.
    - **Total Active**: The number of subscriptions currently running.
    - **Top Spender**: The single most expensive subscription you have.
- **Monthly Trend Chart**: A line graph projecting your spending over the next 6 months.
- **Spending by Category**: A bar chart showing where your money goes (e.g., Streaming vs. Cloud Services).
- **Upcoming Renewals**: A list of subscriptions renewing in the next 30 days.

---

## 💳 Managing Subscriptions

### Viewing Your Subscriptions
Navigate to the **Subscriptions** page from the sidebar. You'll see cards for each service.
- **Search**: Use the search bar efficiently to filter by name (e.g., "Netflix").
- **Filter**: Use the dropdowns to filter by Category.

### The "Side Peek" Experience ✨
Click on any subscription card to open the **Side Peek panel** on the right. behave like Notion:
- **Edit Details**: Click on any text (Name, Cost, Renewal Date) to edit it instantly. No "Save" button needed!
- **Add Properties**: Click `+ Add Property` to add custom fields (e.g., "Shared With", "Plan Type").
- **Reorder**: Drag and drop properties to organize them how you like.

### Adding a New Subscription
1.  Click the **+ Add Subscription** button in the sidebar.
2.  Fill in the details:
    - **Name**: e.g., Spotify.
    - **Cost & Currency**: e.g., 10 USD.
    - **Billing Cycle**: Monthly or Yearly.
    - **Renewal Date**: When is the next payment?
3.  Click **Create**.

---

## 🔔 Reminders & Notifications

TrackMySubs watches your renewal dates for you.
- **When?** You receive emails **7 days**, **3 days**, and **1 day** before a payment is due.
- **Where?** Emails are sent to the address configured in your Admin settings.
- **Simulation**: In development mode, emails appear in the system logs (`/admin/logs`) instead of your inbox.

---

## 🛡️ Admin Features

If you are an Admin (e.g., `admin@webops.com`):
1.  **User Management**: go to **Add User** to invite new team members manually. Public registration is disabled for security.
2.  **System Logs**: go to **Logs** to view the internal `laravel.log`. This is where you can verify that emails are being "sent" by the system.

---

## 🌗 Dark Mode & Themes
The application uses a system-aware **Premium Dark Theme** by default, designed to reduce eye strain and look professional. 
- **Neon Accents**: Key actions are highlighted in Emerald Green (`#50c878`).

---

*Need help? Contact the IT WebOps team.*
