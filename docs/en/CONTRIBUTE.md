# Contributing to Aurora

Thank you for considering contributing to Aurora. This document provides guidelines and information to help you contribute effectively to this project.

## About This Project

Aurora Platform is an academic project developed as part of a technical course. 

Although we accept contributions, please understand that this project was developed by a group of students who are still learning. Response times may vary, and we appreciate your patience.

## Getting Started

Before you begin contributing, make sure you have:

1. Read the [Installation Guide](INSTALL.md) and successfully set up the project locally

2. Familiarized yourself with the existing codebase

3. Checked the existing issues to see if your contribution is already being discussed

## Ways to Contribute

### Reporting Bugs

If you find a bug, please create an issue on GitHub with:

- A clear, descriptive title
- Steps to reproduce the problem
- Expected behavior vs. actual behavior
- Your environment details (PHP version, Laravel version, OS, etc.)
- Screenshots if applicable

### Suggesting Enhancements

We welcome feature suggestions. When proposing enhancements:

- Check if the feature has already been suggested
- Explain the use case and how it benefits users
- Consider if the feature aligns with the project's focus on simplicity
- Be open to discussion about implementation approaches

### Contributing Code

We appreciate code contributions. Here's how to get started:

1. Fork the repository

2. Create a new branch for your feature or bugfix

3. Make your changes following our coding standards

4. Test your changes thoroughly

5. Submit a pull request with a clear description of your changes

## Coding Standards

### PHP/Laravel Standards

Follow the Laravel and PSR coding standards:

- Follow Laravel naming conventions for controllers, models, and migrations
- Write descriptive variable and function names
- Add comments for complex logic

### Database Migrations

Aurora Platform includes nine database migrations, six of which are project-specific. These migrations are carefully ordered to handle table dependencies correctly.

**Important Rules for Migrations:**

1. **Never modify existing migrations** that have been run in any environment

2. **Never change the order** of existing migrations

3. **Always create new migrations** when you need to modify database structure

4. **Follow the naming convention**: use descriptive names

5. **Test your migrations** by running both `migrate` and `rollback` commands

#### Migration Order and Dependencies

The existing migrations are structured to avoid foreign key constraint errors. When creating new migrations that reference existing tables:

- Ensure your migration runs after the tables it references are created

- Use proper foreign key constraints with appropriate `onDelete` and `onUpdate` actions

- Test the complete migration sequence from a fresh database

#### Example of Creating a New Migration

```bash
php artisan make:migration add_column_to_users_table
```

Always use descriptive migration names that clearly indicate what the migration does.

### Frontend Code

- Follow consistent indentation
- Keep the style file organized
- Comment complex JavaScript logic
- Test UI changes across different screen sizes

### Blade Templates

- Keep templates clean and readable
- Use Laravel's translation helpers for all user-facing text

## Translation and Localization

Aurora Platform currently supports two languages:

- **English (en)** — Default Language

- **Portuguese Brazilian (pt_BR)** — Secondary Language

### Adding Translations

If you're modifying or adding features that include user-facing text:

1. Add translation keys to all subdirectories

2. Use the `trans()` helper for translation.

3. Keep translation files organized by context

### Language Configuration

The system language is set in the `.env` file:

```env
APP_LOCALE=en             # Current options: en, pt_BR
APP_FALLBACK_LOCALE=en
```

When adding new language support:

1. Create a new directory in `lang/` with the locale code

2. Copy the structure from `lang/en/`

3. Translate all keys

4. Update documentation to reflect the new language support

## Testing

Before submitting your contribution:

1. **Manual Testing**: Test all functionality affected by your changes

2. **Cross-browser Testing**: Ensure UI changes work in major browsers

3. **Database Testing**: Run migrations and seeders on a fresh database

4. **Error Testing**: Test error scenarios and edge cases

While we don't currently have automated tests, we encourage contributors to write tests if they're comfortable doing so.

## Pull Request Process

1. **Branch Naming**: Use descriptive branch names like `feature/course-tags` or `bugfix/login-error`

2. **Commit Messages**: Write clear commit messages:

   - Use present tense ("Add feature" not "Added feature")
   - Be descriptive, but concise

3. **Pull Request Description**: Include:

   - What changes were made
   - Why the changes were necessary
   - How to test the changes
   - Screenshots for UI changes

4. **Review Process**:

   - Be responsive to feedback
   - Make requested changes promptly
   - Ask questions if you don't understand feedback

## Project Structure

Understanding the project structure will help you navigate the codebase:

```
aurora/
├── app/
│   ├── Console/              # Application Console Commands
│   ├── Http/
│   │   ├── Controllers/      # Application Controllers
│   │   │   ├── Admin/
│   │   │   └── Auth/
│   │   │   └── Course/
│   │   │   └── Home/
│   │   │   └── User/
│   │   ├── Middleware/       # Application Middlewares
│   │   ├── Requests/         # Application Requests
│   │   │   ├── Admin/
│   │   │   └── Auth/
│   │   │   └── User/
│   ├── Models/               # Application Models
│   ├── Providers/            # Application Providers
│   ├── Rules/                # Application Rules
│   ├── Services/             # Application Services
│   ├── Traits/               # Application Traits
│   └── helpers.php           # Application Helpers
├── database/
│   ├── factories/            # Database Factories
│   └── migrations/           # Database Migrations
│   └── seeders/              # Database Seeders
├── docs/                     # Aurora Documentation
│   ├── assets/
│   └── en/
│   └── pt_BR/
├── lang/                     # Translation Files
│   ├── en/
│   └── pt_BR/
├── public/                   # Public Assets
├── resources/
│   ├── assets/
│   │   └── fonts/ 
│   ├── css/                  # Aurora Stylesheets
│   ├── js/                   # Aurora Scripts
│   └── views/                # Blade Templates
│       ├── admin/
│       └── aurora/           # Aurora Components
│       └── auth/
│       └── courses/
│       └── home/
│       └── layouts/
│       └── user/
├── routes/                   # Application Routes
│   ├── web/
│   │   ├── admin.php
│   │   └── auth.php
│   │   └── guest.php
│   │   └── public.php
│   └── web.php
└── screenshots/              # Aurora Screenshots
```

## Code of Conduct

### Be Respectful

- Treat all contributors with respect
- Be constructive in feedback
- Accept that we're all learning
- Remember that English may not be everyone's first language

### Be Patient

- Response times may vary
- Not all suggestions can be implemented
- Some discussions may take time to reach consensus

## License

By contributing to Aurora Platform, you agree that your contributions will be licensed under the **MIT License**.

## Additional

**Remember**: This project values simplicity and maintainability. When in doubt, choose the simpler solution that's easier for others to understand and maintain.