# Learn Laravel + Inertia.js + Vue

A modern web application built with Laravel 12, Inertia.js, and Vue.js to demonstrate advanced user management, authorized actions, and interactive UI features.

## 🚀 Key Features

### 👤 User Management

- **Profile Avatars**: Complete avatar upload system with automatic image processing and storage on the public disk.
- **Smart Fallbacks**: Automatic default avatar display for users without custom photos.
- **Visual Polish**: Premium UI design with rounded avatars, borders, and shadows in navigation and dashboard.

### 🔍 Advanced Search & Navigation

- **Live Search**: Debounced (300ms) search functionality for filtering users by Name or Email.
- **Persistent State**: Search terms are preserved in the URL and input field across page reloads and pagination.
- **Custom Pagination**: Dedicated pagination component with "Previous/Next" disabled states and results counter.
- **Query String Preservation**: Search filters remain active when navigating between pages.

### 🔐 Authorization & Security

- **Admin Policies**: Restricted access to sensitive actions (like deletion) using Laravel Policies.
- **Dynamic UI**: Action buttons (like Delete) only appear for authorized users (Admin).
- **Secure Deletion**: Server-side permission verification via `Gate::authorize`.
- **Cleanup Logic**: Automatic removal of avatar files from storage when a user is deleted.

### 🌟 Interactive UX/UI

- **Global Flash Notifications**: Animated pop-up system in the main layout for success messages.
- **Auto-Hide Logic**: Notifications automatically disappear after 2 seconds using Vue watchers and timers.
- **Smooth Transitions**: Vue `<Transition>` components used for elegant UI entries and exits.
- **Modern Styling**: Built with Tailwind CSS for a sleek, responsive design.

## 🛠 Technology Stack

- **Backend**: Laravel 12 (PHP 8.2+)
- **Frontend**: Vue.js 3 (Composition API)
- **Adapter**: Inertia.js (The glue between Laravel and Vue)
- **Styling**: Tailwind CSS
- **State Management**: Inertia Share & Vue Refs/Watchers

## 🔧 Installation & Setup

1. **Clone the repository**

    ```bash
    git clone https://github.com/belal-Salah1/learn_laravel_interia.js.git
    cd learn_laravel_interia.js
    ```

2. **Install Dependencies**

    ```bash
    composer install
    npm install
    ```

3. **Environment Setup**

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4. **Database & Storage**

    ```bash
    # Configure your database in .env first
    php artisan migrate --seed
    php artisan storage:link
    ```

5. **Run the Application**

    ```bash
    # Terminal 1
    php artisan serve

    # Terminal 2
    npm run dev
    ```

## 📝 Admin Access

To test the admin-only features (like deleting users):

- Log in with email: `admin@email.com`
- Any user logged in with this email (case-insensitive) will have full administrative privileges.
