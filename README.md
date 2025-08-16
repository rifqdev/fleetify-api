# Fleetify API - Employee Attendance System Backend

This repository contains the backend API for the Fleetify Employee Attendance System. It is built using the Laravel framework and provides a robust set of endpoints for managing employees, departments, and attendance records.

## Table of Contents

- [Features](#features)
- [Technologies Used](#technologies-used)
- [ERD (Entity-Relationship Diagram)](#erd-entity-relationship-diagram)
- [Setup & Installation](#setup--installation)
- [API Endpoints](#api-endpoints)
- [Testing](#testing)
- [Contributing](#contributing)
- [License](#license)

## Features

-   **Employee Management:** CRUD (Create, Read, Update, Delete) operations for employee records.
-   **Department Management:** CRUD operations for department records.
-   **Attendance Tracking:**
    -   Record employee clock-in.
    -   Record employee clock-out.
    -   Retrieve attendance history with filtering by date and department.
    -   Calculate punctuality based on department's maximum clock-in/out times.
-   **Dashboard API:** Provides summarized statistics for the frontend dashboard.

## Technologies Used

-   **Backend Framework:** Laravel (PHP)
-   **Database:** MySQL
-   **API Documentation:** L5-Swagger (OpenAPI/Swagger UI)

## ERD (Entity-Relationship Diagram)

Below is the Entity-Relationship Diagram (ERD) illustrating the database schema:

-   **employee**
    -   `id` (PK)
    -   `employee_id` (unique, varchar, 50)
    -   `departement_id` (int, 11) (FK → department.id)
    -   `name` (varchar, 255)
    -   `address` (text)
    -   `created_at`
    -   `updated_at`

-   **departement**
    -   `id` (PK)
    -   `departement_name` (varchar, 255)
    -   `max_clock_in_time` (time)
    -   `max_clock_out_time` (time)

-   **attendance**
    -   `id` (PK)
    -   `employee_id` (varchar, 50) (FK → employee.employee_id)
    -   `attendance_id` (varchar, 100)
    -   `clock_in` (timestamp)
    -   `clock_out` (timestamp)
    -   `created_at`
    -   `updated_at`

-   **attendance_history**
    -   `id` (PK)
    -   `employee_id` (varchar, 50) (FK → employee.employee_id)
    -   `attendance_id` (varchar, 100) (FK → attendance.attendance_id)
    -   `date_attendance` (timestamp)
    -   `attendance_type` (tinyint, 1) → (1 = In, 2 = Out)
    -   `description` (text)
    -   `created_at`
    -   `updated_at`

## Setup & Installation

Follow these steps to get the project up and running on your local machine:

1.  **Clone the repository:**
    ```bash
    git clone <repository-url>
    cd fleetify-api
    ```

2.  **Install Composer dependencies:**
    ```bash
    composer install
    ```

3.  **Create and configure the environment file:**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
    Edit the `.env` file and configure your database connection (e.g., `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).

4.  **Run database migrations and seeders:**
    ```bash
    php artisan migrate --seed
    ```
    This command will create the necessary tables and populate them with initial data (including 50 employees).

5.  **Generate API Documentation:**
    ```bash
    php artisan l5-swagger:generate
    ```

6.  **Start the Laravel development server:**
    ```bash
    php artisan serve
    ```
    The API will be accessible at `http://localhost:8000` (or your configured host/port).

## API Endpoints

Detailed API documentation is available via Swagger UI. Once the development server is running, you can access it at:

[http://localhost:8000/api/documentation](http://localhost:8000/api/documentation)

Key endpoint categories include:

-   Department Management (CRUD)
-   Employee Management (CRUD)
-   Attendance Management (Clock In, Clock Out, History)
-   Dashboard Statistics

## Testing

To run the automated tests for the backend, use the following command:

```bash
php artisan test
```

## Contributing

Contributions are welcome! Please follow these steps:

1.  Fork the repository.
2.  Create a new branch (`git checkout -b feature/your-feature-name`).
3.  Make your changes.
4.  Commit your changes (`git commit -am 'feat: Add new feature'`).
5.  Push to the branch (`git push origin feature/your-feature-name`).
6.  Create a new Pull Request.

## License

The Fleetify API backend is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).