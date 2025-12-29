# Installation Guide

This guide provides detailed instructions for installing and configuring Aurora Platform.

## System Requirements

Before installing Aurora Platform, ensure your system meets the following requirements:

- **PHP**: 8.2 or Higher
- **Composer**: Latest Stable Version
- **NodeJS**: 18.x or Higher
- **NPM**: Comes With Node.js
- **MySQL**: 8.0 or Higher
- **Web Server**: Apache or Nginx

### PHP Extensions Required

Ensure the following PHP extensions are installed and enabled:

- BCMath
- Ctype
- Fileinfo
- JSON
- Mbstring
- OpenSSL
- PDO
- PDO MySQL
- Tokenizer
- XML

## Installation Steps

### 1. Clone the Repository

```bash
git clone https://github.com/samucarsilva/aurora.git

cd aurora
```

### 2. Install Dependencies

Install PHP dependencies using Composer:

```bash
composer install
```

Install JavaScript dependencies using npm:

```bash
npm install
```

### 3. Environment Configuration

Create your environment configuration file:

```bash
cp .env.example .env
```

Open the `.env` file and configure the following essential settings:

#### Database Configuration

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=aurora
DB_USERNAME=username
DB_PASSWORD=password
```

#### Application Settings

```env
APP_NAME="Aurora"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
```

#### Mail Configuration (Required for password reset and notifications)

```env
MAIL_MAILER=smtp
MAIL_HOST=smtpHost
MAIL_PORT=587
MAIL_USERNAME=yourEmail@example.com
MAIL_PASSWORD=yourPassword
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@aurora.com
MAIL_FROM_NAME="${APP_NAME}"
```

#### Language Configuration

Aurora Platform supports two languages. Set your preferred default language:

```env
APP_LOCALE=en             # Options: en, pt_BR
APP_FALLBACK_LOCALE=en
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Database Setup

Create the database specified in your `.env` file, then run migrations and seeders:

```bash
php artisan migrate --seed
```

This command will:

- Create all necessary database tables
- Populate the database with sample data
- Create a default Super Admin account

### 6. Storage Configuration

Create the symbolic link for file storage:

```bash
php artisan storage:link
```

This allows the application to serve uploaded files (course thumbnails, user profile pictures, etc.).

### 7. Build Frontend Assets

For development:

```bash
npm run dev
```

For production:

```bash
npm run build
```

### 8. Start the Development Server

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`.

## Post-Installation Configuration

### Super Admin Setup

Aurora Platform has a role-based permission system with two types of administrators:

**Super Admin**

- Has complete access and control over the entire system
- Can manage all users including other administrators
- Cannot be demoted or deleted by other admins
- Defined by email address in the `.env` file

**Regular Admin**

- Can manage courses, lessons, and regular users
- Cannot manage or view the Super Admin account
- Can be promoted or demoted by the Super Admin

#### Configuring the Super Admin

The Super Admin is identified by their email address. Set this in your `.env` file:

```env
SUPER_ADMIN_EMAIL="admin@aurora.com"
```

When you run the database seeder, a user with this email will be created automatically as the Super Admin. The default credentials from the seeder are:

- **Email**: admin@aurora.com

- **Password**: password

**Security Warning**: Change the Super Admin password immediately after first login.

### Adding Additional Administrators

You can promote existing users to administrator status or create new admin accounts using the interactive command:

```bash
php artisan aurora:admin
```

This command will guide you through the process of creating a new administrator account with step-by-step prompts.

#### Administrator Password Guidelines

For security purposes, administrator passwords should:

- Be at least 20 characters long
- Include uppercase and lowercase letters
- Include numbers
- Include special characters

**Note**: This is only a recommendation. The minimum password required for administrators is 12 characters.

### Platform Branding

After installation, you can customize the platform's branding through the admin panel:

1. Log in as Super Admin

2. Navigate to Aurora

3. Update the site name

4. Upload a custom logo

## Troubleshooting

### Common Issues

**Database Connection Failed**

If you see a database connection error, verify:
- MySQL is running

- Database credentials in `.env` are correct
- The specified database exists
- The database user has proper permissions

**Storage Permission Errors**

If you encounter file upload errors:

```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

**Note**: It is recommended to create the symbolic link to the `storage/` folder in the **command prompt**, with administrator privileges.

**Assets Not Loading**

If CSS/JS files are not loading:

```bash
npm run build
php artisan optimize:clear
```

**Migration Errors**

Aurora Platform includes nine migrations, six of which are specific to this project. The migrations are carefully ordered to handle table dependencies. If you encounter migration errors:

1. Ensure your database is empty before running migrations

2. Do not modify the order of existing migrations

3. If you need to add columns to existing tables, create a new migration rather than modifying existing ones

## Production Deployment

For production environments, additional steps are required:

1. Set `APP_ENV=production` and `APP_DEBUG=false` in `.env`

2. Configure a proper web server (Apache/Nginx)

3. Set appropriate file permissions

4. Enable HTTPS

5. Configure a production-ready database

6. Set up proper backup procedures

7. Configure queue workers for background jobs

8. Enable caching with Redis or Memcached

Detailed production deployment instructions are beyond the scope of this guide. Consult the Laravel deployment documentation for comprehensive guidance.

## Next Steps

Once installation is complete:

1. Change the default Super Admin password

2. Configure email settings for password reset functionality

3. Customize platform branding

4. Create your first course

5. Review security settings

For information about contributing to the project, see [CONTRIBUTE.md](CONTRIBUTE.md).