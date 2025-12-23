# Quick Setup Guide

## For Reviewers

This is a Laravel-based Company Management System with full CRUD functionality.

### Quick Start

1. **Prerequisites**: PHP 8.2+, Composer, Node.js & NPM

2. **Install dependencies**:
   ```bash
   composer install
   npm install
   ```

3. **Setup environment**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Run migrations and seed**:
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Link storage**:
   ```bash
   php artisan storage:link
   ```

6. **Build assets**:
   ```bash
   npm run build
   ```

7. **Start server**:
   ```bash
   php artisan serve
   ```

8. **Access the application**:
   - URL: http://localhost:8000
   - Login: admin@admin.com
   - Password: password

### Key Features to Test

1. **Login** - Use admin@admin.com / password
2. **View Companies** - You'll see the companies list page
3. **Add Company** - Click "Add New Company" button
   - Name is required
   - Email and Website must be unique
   - Logo must be min 100x100px
4. **Edit Company** - Click "Edit" on any company
5. **Delete Company** - Click "Delete" with confirmation

### Project Highlights

✅ Laravel authentication (registration disabled)
✅ Resource controller with standard methods
✅ Database migrations for companies table
✅ Admin user seeded (admin@admin.com)
✅ Full validation on all fields
✅ Logo storage in storage/app/public
✅ Unique constraints on email and website
✅ Bootstrap UI matching the requested design
✅ File upload with dimension validation (min 100x100)
✅ Automatic cleanup of old logos on update/delete

### Technologies

- Laravel 12.x
- Laravel UI (Bootstrap 5)
- SQLite database
- Blade templates
- Laravel validation
- Resource controllers

### File Structure

Key files to review:
- `app/Http/Controllers/CompanyController.php` - CRUD logic
- `app/Models/Company.php` - Company model
- `database/migrations/*_create_companies_table.php` - Schema
- `database/seeders/AdminUserSeeder.php` - Admin seed
- `resources/views/companies/*.blade.php` - Views
- `routes/web.php` - Routes

### Database Schema

**Companies Table**:
- id (primary key)
- name (required)
- email (unique, nullable)
- logo (nullable)
- website (unique, nullable)
- timestamps

### Notes

- Registration is disabled as per requirements
- Only authenticated users can access companies
- Logos are stored in storage/app/public/logos
- Symbolic link created for public access
- All CRUD operations include proper validation
- Success/error messages shown via flash messages
