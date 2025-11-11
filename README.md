# Laravel Roles and Permissions with Spatie

This is a Laravel application demonstrating the implementation of role-based access control (RBAC) and permissions using the popular [Spatie Laravel Permission](https://spatie.be/docs/laravel-permission/v6/introduction) package. It integrates with Laravel Jetstream, Livewire, and includes a comprehensive seeding strategy for initial roles and permissions.

## Key Technologies

*   **Laravel 12.x**: The PHP framework for web artisans.
*   **Spatie Laravel Permission 6.x**: For managing user roles and permissions.
*   **Laravel Jetstream**: A beautifully designed application scaffolding for Laravel.
*   **Livewire**: A full-stack framework for Laravel that makes building dynamic interfaces simple.
*   **PHP Flasher**: A package to display flash notifications.

## Features

*   **User Authentication and Registration**: Powered by Laravel Jetstream.
*   **Role Management**: Create, Read, Update, and Delete user roles.
*   **Permission Management**: Create, Read, Update, and Delete individual permissions.
*   **Assigning Permissions to Roles**: Easily associate permissions with specific roles.
*   **Assigning Roles to Users**: Grant roles to users, inheriting their associated permissions.
*   **Granular Access Control**: Implemented using Spatie's `role` and `permission` middleware to protect routes and actions.
*   **Comprehensive Seeding**: Initial setup includes predefined roles and permissions for quick deployment.

## Predefined Roles (via `RoleAndPermissionSeeder`)

The `database/seeders/RoleAndPermissionSeeder.php` file sets up the following roles:

*   `super-admin`: Possesses all available permissions within the application.
*   `admin`: Has permissions to manage roles, permissions, and users.
*   `user`: Has basic permissions, primarily for viewing user-related information.

## Predefined Permissions (via `RoleAndPermissionSeeder`)

The seeder also defines a comprehensive set of permissions:

*   **Role Management**: `role-list`, `role-create`, `role-show`, `role-update`, `role-delete`
*   **Permission Management**: `permission-list`, `permission-create`, `permission-show`, `permission-update`, `permission-delete`
*   **User Management**: `user-list`, `user-create`, `user-show`, `user-update`, `user-delete`

## Installation

Follow these steps to get the project up and running on your local machine:

1.  **Clone the repository:**
    ```bash
    git clone https://github.com/your-username/Laravel_Roles_and_Permissions_with_Spatie.git
    cd Laravel_Roles_and_Permissions_with_Spatie
    ```

2.  **Install PHP dependencies:**
    ```bash
    composer install
    ```

3.  **Install Node.js dependencies:**
    ```bash
    npm install
    ```

4.  **Configure your environment:**
    Copy the `.env.example` file to `.env` and update your database credentials and other environment variables.
    ```bash
    cp .env.example .env
    ```

5.  **Generate an application key:**
    ```bash
    php artisan key:generate
    ```

6.  **Run database migrations and seed the database:**
    This command will create the necessary tables, including those for Spatie permissions, and populate them with the initial roles and permissions defined in `RoleAndPermissionSeeder.php`.
    ```bash
    php artisan migrate --seed
    ```

7.  **Compile frontend assets:**
    ```bash
    npm run dev
    # or for production
    # npm run build
    ```

8.  **Start the local development server:**
    ```bash
    php artisan serve
    ```

    The application will typically be available at `http://127.0.0.1:8000`.

## Usage

1.  **Register a new user**: Access the registration page (e.g., `/register`). Newly registered users will not have any roles assigned by default.
2.  **Assign `super-admin` role**: To access the full management features, you will need to manually assign the `super-admin` role to a user in your database. Alternatively, you can modify the `DatabaseSeeder.php` to create a `super-admin` user automatically.
3.  **Access Management Panels**:
    *   Log in as a user with appropriate roles (e.g., `super-admin`).
    *   Navigate to `/roles` to manage roles.
    *   Navigate to `/permissions` to manage permissions.
    *   Navigate to `/users` to manage users and assign/revoke roles and permissions.

## Database Structure (Spatie Laravel Permission)

The Spatie Laravel Permission package adds the following tables to your database:

*   `roles`: Stores role names and guard names.
*   `permissions`: Stores permission names and guard names.
*   `model_has_roles`: Pivot table linking models (e.g., `User`) to roles.
*   `model_has_permissions`: Pivot table linking models (e.g., `User`) to direct permissions.
*   `role_has_permissions`: Pivot table linking roles to permissions.

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).