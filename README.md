# SkillSync

**SkillSync** is a B2B Freelancer Management System designed to streamline timesheet tracking, contract management, and approval workflows between freelancers and managers.

![SkillSync Dashboard](https://via.placeholder.com/800x400?text=SkillSync+Dashboard+Preview)

## 🚀 Tech Stack

-   **Backend**: Laravel 9 (PHP 8.0+)
-   **Frontend**: Vue 3 (Composition API) via Inertia.js
-   **Styling**: Tailwind CSS
-   **Database**: PostgreSQL
-   **Architecture**: Monolithic with Service-Repository patterns

## ✨ Key Features

-   **Role-Based Access Control (RBAC)**: Distinct dashboards for Freelancers, Managers, and Finance.
-   **Timesheet State Machine**: Robust workflow handling (Draft → Submitted → Approved/Rejected → Paid).
-   **Dynamic Dashboard**: Real-time statistics and historical data visualization.
-   **Contract Management**: Links timesheets to specific client contracts.

## 🛠️ Installation

### Prerequisites
-   PHP 8.0 or higher
-   Composer
-   Node.js & NPM
-   PostgreSQL

### Setup Steps

1.  **Clone the repository**
    ```bash
    git clone https://github.com/mishanshrestha18/SkillSync.git
    cd SkillSync
    ```

2.  **Install Dependencies**
    ```bash
    composer install
    npm install
    ```

3.  **Environment Configuration**
    Copy the example environment file and generate the application key:
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4.  **Database Setup**
    Configure your `.env` file with your PostgreSQL credentials.
    > **Note**: If using a local tunnel (e.g., Cloudflare), ensure `DB_HOST` matches your tunnel URL or `127.0.0.1` depending on your network setup, and check `DB_PORT`.

5.  **Run Migrations & Seed**
    Initialize the database schema and populate it with test users:
    ```bash
    php artisan migrate:fresh --seed
    ```

6.  **Compile Assets**
    ```bash
    npm run dev
    ```

7.  **Serve Application**
    ```bash
    php artisan serve
    ```

## 🔐 Default Credentials (Seeded Data)

| Role | Email | Password |
|------|-------|----------|
| **Manager** | `manager@skillsync.com` | `password` |
| **Freelancer** | `freelancer@skillsync.com` | `password` |
| **Finance** | `finance@skillsync.com` | `password` |

## 🤝 Contributing

1.  Fork the repository
2.  Create your feature branch (`git checkout -b feature/amazing-feature`)
3.  Commit your changes (`git commit -m 'Add some amazing feature'`)
4.  Push to the branch (`git push origin feature/amazing-feature`)
5.  Open a Pull Request

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
