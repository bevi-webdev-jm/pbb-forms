Laravel 10 Starter
A robust and feature-rich Laravel 10 boilerplate for rapid project setup. This repository is pre-configured with essential tools to accelerate your development workflow and get you building your application's core functionality right away.

✨ Features
This starter kit includes a suite of powerful features right out of the box:

User Authentication: A complete and secure user login, registration, and password management system.

Roles Management: Easily define and assign user roles to control access and permissions.

Activity Logs: Track user actions and system events for monitoring and auditing.

Developer-Friendly Utilities: A collection of functions and helpers designed to simplify common development tasks and improve code efficiency.

💻 Prerequisites
Before you begin, ensure you have the following installed on your system:

PHP >= 8.1

Composer

Node.js & npm

A database (MySQL, SQLServer, ..etc)

🚀 Setup Instructions
Follow these steps to get the project up and running on your local machine.

1. Clone the repository
   Open your terminal or command prompt and run the following command, replacing <URL> with the repository URL and <app-name> with your desired project folder name.

```bash
    git clone <URL> <app-name>
```

2. Navigate to the project directory
   Change into the new project directory:

```bash
    cd <app-name>
```

3. Install dependencies
   Install the project's backend dependencies using Composer and frontend dependencies using npm.

```bash
    composer install
    npm install
```

4. Environment configuration
   Create your .env file by copying the contents from the provided example file:

```bash
    cp .env.example .env
```

Next, open the newly created .env file and update the database connection details to match your local environment.

5. Run migrations and seed the database
   Execute the following command to create the database tables and populate them with essential seed data:

```bash
    php artisan migrate:fresh --seed
```

6. Start the development server
   Start the built-in PHP development server to run the application locally:

```bash
    php artisan serve
```

7. Access the application
   The application should now be accessible in your web browser at the following URL:

```bash
    http://127.0.0.1:8000/
```

📄 License
This project is open-source and licensed under the MIT License.
