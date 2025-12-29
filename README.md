<p align="center">
  <img src="docs/assets/logo/aurora-logo-white.png" alt="Aurora Logo" width="240">
</p>

<p align="center">
  An open-source Learning Management System — LMS — built with Laravel.
</p>

<p align="center">
  <a href="#about-aurora"> About </a> ▪
  <a href="#features"> Features </a> ▪
  <a href="#tech-stack"> Tech Stack </a> ▪
  <a href="#installation"> Installation </a> ▪
  <a href="#usage"> Usage </a> ▪
  <a href="#contributing"> Contributing </a> ▪
  <a href="#license"> License </a>
</p>

<p align="center">
  <a href="README.pt-BR.md"> Leia em Português </a>
</p>

## About Aurora

Aurora Platform is a self-hostable Learning Management System — LMS — built with Laravel as an academic project. It was developed by a group of students as our final project, focusing on core LMS — Learning Management System — features.

**What Aurora Provides**: The fundamental cycle of online learning: administrators can create courses and organize lessons, users can enroll and track their progress, and the system generates certificates upon course completion. It includes role-based access control, platform branding customization, and bilingual support.

**Ideal Use Cases**:

- Small to medium businesses implementing basic employee training programs;

- Individual course creators launching educational content;

- Educational institutions with straightforward course delivery needs;

- Developers seeking a Laravel codebase to learn from or build upon;

- Organizations needing a customizable foundation for their specific LMS requirements.

**Project Scope**: This is a **Foundational LMS** — it handles core learning management workflows effectively but doesn't include advanced enterprise features like detailed analytics, assessment tools, or complex reporting. The admin dashboard includes a placeholder for future analytics implementation; evaluation tools — quizzes — were planned but are currently out of scope.

**Technical Foundation**: The codebase emphasizes maintainability and attempts to follow Laravel best practices. All files were created specifically for this project, making it easy to understand the complete system architecture without navigating legacy code or unnecessary abstractions.

**Open Source**: While originally created as an academic exercise, Aurora is shared under the MIT license. This means you can freely use, modify, and deploy it — commercially or otherwise. The project serves both as a functional system and as a learning resource for understanding LMS architecture.

**Current Status**: Aurora is functional and can be deployed for production use in appropriate contexts. Future enhancements are possible, but not guaranteed.

## Features

**Course Management**

- Create and organize courses with multiple lessons
- Support for video lessons (upload or embed from platforms like YouTube)
- Text-based lesson content
- Lesson ordering and organization

**User System**

- User registration and authentication
- Password reset functionality
- Role-based access control
- User profile management

**Learning Experience**

- Course enrollment system
- Progress tracking per course
- Mark lessons as completed
- Certificate generation upon course completion

**Administration**

- Admin panel for managing courses, lessons, and users
- Platform branding customization (logo and site name)
- User management with role assignment
- Super Admin role for managing other administrators

## Tech Stack

**Frontend**

- Blade Template
- Bootstrap 5
- Vite
- JavaScript

**Backend**

- PHP 8.2+
- Laravel 12
- MySQL

## Installation

#### Requirements

- PHP 8.2 or Higher
- Composer
- NodeJS 18+ and NPM
- MySQL 8.0+

#### Setup Instructions

1. Clone the repository:

```bash
git clone https://github.com/samucarsilva/aurora.git

cd aurora
```

2. Install PHP dependencies:

```bash
composer install
```

3. Install JS dependencies:

```bash
npm install
```

4. Create your environment file:

```bash
cp .env.example .env
```

5. Configure your `.env` file with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=database
DB_USERNAME=username
DB_PASSWORD=password
```

6. Generate application key:

```bash
php artisan key:generate
```

7. Run migrations and seed the database:

```bash
php artisan migrate --seed
```

8. Create storage link:

```bash
php artisan storage:link
```

9. Build front-end assets:

```bash
npm run build
```

10. Start the development server:
```bash
php artisan serve
```

#### Admin Credentials

After seeding, you can log in with:

- **Email**: Check the seeder file for default admin credentials

- **Password**: Check the seeder file for default admin credentials

**Important**: Change these credentials immediately after first login.

## Usage

Detailed usage instructions can be found in the [installation manual](docs/en/INSTALL.md).

**Note**: This is an academic project. While functional, it may not be production-ready for high-traffic enterprise environments without additional security hardening and optimization.

## Contributing

This project was created as an academic exercise, but contributions are welcome. If you find bugs or want to suggest improvements, feel free to open an issue or submit a **pull request**.

Please note that response times may vary.

## License

This project is licensed under the **MIT License** — see the [LICENSE](LICENSE.md) file for details.