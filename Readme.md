# Client Management System

This repository contains a **Backend** built with **Laravel** and a **Frontend** built with **React.js**. Follow the instructions below to set up and run the project locally.

---

## Project Overview

This system allows to manage clients, users, and related data. It includes authentication via **Laravel Passport** and a responsive React.js dashboard.

**Tech Stack:**
- **Backend:** Laravel, MySQL, Docker, Laravel Passport
- **Frontend:** React.js, Tailwind CSS
- **Queue Management:** Laravel Queues for background jobs

---

## Backend (Laravel) Setup

### Prerequisites
- Docker & Docker Compose
- PHP >= 8.2
- Composer

### Installation Steps

1. Navigate to the backend directory:  
   ```bash
   cd Client_Mgmt
   ```
2. Install PHP dependencies:
    ```bash
   composer install
   ```
3. Copy .env.example to .env:
    ```bash
   cp .env.example .env
   ```
4. Build Docker containers:
    ```bash
   ./vendor/bin/sail build --no-cache
   ```
5. Start Docker containers:
    ```bash
   ./vendor/bin/sail up -d
   ```
6. Generate Passport keys:
    ```bash
   ./vendor/bin/sail artisan passport:keys
   ```
7. Run database migrations:
    ```bash
   ./vendor/bin/sail artisan migrate
   ```
8. Create Passport personal client:
    ```bash
   ./vendor/bin/sail artisan passport:client --personal
   ```
9. Create Passport password grant client:
    ```bash
   ./vendor/bin/sail artisan passport:client --password
   ```
10. Copy the Client ID and Client Secret to .env:
    ```bash
    OAUTH_CLIENT_ID=your_client_id
    OAUTH_CLIENT_SECRET=your_client_secret
    ```
11. Seed the database:
    ```env
    ./vendor/bin/sail artisan module:seed
    ```
12. Login using the default admin account:
    ```bash
    Email: admin@example.com
    Password: password
    ```
13. Run queue worker for imports or background jobs:
    ```bash
    ./vendor/bin/sail artisan queue:work
    ```

---

## Frontend (React.js) Setup

### Prerequisites
- npm

### Installation Steps

1. Navigate to the frontend directory:
    ```bash
    cd client_mgmt_dashboard
    ```
2. Install dependencies:
    ```bash
    npm install
    ```
3. Start the development server:
    ```bash
    npm run dev
    ```

### Notes

- Ensure Docker is running before starting the backend.
- Run the backend first to ensure API connectivity.
- Stop Docker containers after use:
    ```bash
    ./vendor/bin/sail down
    ```