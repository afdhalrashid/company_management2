# Company Management System

A Laravel-based company management system with authentication and full CRUD functionality for managing companies.

## Features

- **Authentication**: Admin login (no registration - admin account is pre-seeded)
- **CRUD Operations**: Create, Read, Update, and Delete companies
- **Company Fields**:
  - Name (required)
  - Email (unique, optional)
  - Logo (min 100x100px, stored in storage/app/public)
  - Website (unique, optional)
- **Validation**: All inputs are validated using Laravel's built-in validation
- **Resource Controllers**: Uses Laravel's resource controllers with standard methods
- **Responsive UI**: Built with Bootstrap for a clean, modern interface

## Requirements

- PHP >= 8.2
- Composer
- Node.js & NPM
- SQLite (or configure your preferred database)

## Installation

1. Clone the repository:
   ```bash
   git clone <your-repository-url>
   cd 2QAlliance_CompanyManagement
   ```

2. Install PHP dependencies:
   ```bash
   composer install
   ```

3. Install Node dependencies:
   ```bash
   npm install
   ```

4. Create environment file:
   ```bash
   cp .env.example .env
   ```

5. Generate application key:
   ```bash
   php artisan key:generate
   ```

6. Run migrations and seed the database:
   ```bash
   php artisan migrate:fresh --seed
   ```

7. Create symbolic link for storage:
   ```bash
   php artisan storage:link
   ```

8. Build assets:
   ```bash
   npm run build
   ```

9. Start the development server:
   ```bash
   php artisan serve
   ```

## Default Credentials

- **Email**: admin@admin.com
- **Password**: password

## Usage

1. Navigate to `http://localhost:8000` (or your configured URL)
2. Login with the default credentials
3. You'll be redirected to the Companies page
4. Click "Add New Company" to create a new company
5. Fill in the company details (name is required)
6. Upload a logo (optional, must be at least 100x100 pixels)
7. Click "Create Company" to save
8. Use "Edit" or "Delete" buttons to manage existing companies

## Database Schema

### Companies Table
- `id` - Primary key
- `name` - String (required)
- `email` - String (unique, nullable)
- `logo` - String (path to logo file, nullable)
- `website` - String (unique, nullable)
- `created_at` - Timestamp
- `updated_at` - Timestamp

### Users Table
- Default Laravel users table with seeded admin user

## Features Implementation

### Validation
- Name: Required, max 255 characters
- Email: Valid email format, unique in companies table
- Website: Valid URL format, unique in companies table
- Logo: Must be an image (jpeg, png, jpg, gif), minimum dimensions 100x100px

### File Storage
- Logos are stored in `storage/app/public/logos`
- Accessible via symbolic link at `public/storage/logos`
- Old logos are automatically deleted when updating or deleting a company

### Security
- Authentication required for all company operations
- Registration is disabled (admin-only access)
- CSRF protection on all forms
- Confirmation prompt before deleting companies

## Routes

- `GET /` - Redirects to login
- `GET /login` - Login page
- `POST /login` - Login submission
- `POST /logout` - Logout
- `GET /home` - Redirects to companies index
- `GET /companies` - List all companies
- `GET /companies/create` - Show create form
- `POST /companies` - Store new company
- `GET /companies/{company}/edit` - Show edit form
- `PUT /companies/{company}` - Update company
- `DELETE /companies/{company}` - Delete company

## Technologies Used

- **Backend**: Laravel 12.x
- **Frontend**: Bootstrap 5, Blade templates
- **Authentication**: Laravel UI
- **Database**: SQLite (configurable)
- **File Storage**: Laravel's filesystem with public disk

## Project Structure

```
app/
├── Http/Controllers/
│   ├── CompanyController.php - Handles all company CRUD operations
│   └── HomeController.php - Redirects to companies index
└── Models/
    └── Company.php - Company model with fillable fields

database/
├── migrations/
│   └── 2025_12_23_084311_create_companies_table.php - Companies table schema
└── seeders/
    ├── AdminUserSeeder.php - Seeds admin user
    └── DatabaseSeeder.php - Main seeder

resources/views/
├── companies/
│   ├── index.blade.php - List all companies
│   ├── create.blade.php - Create company form
│   └── edit.blade.php - Edit company form
└── layouts/
    └── app.blade.php - Main layout (from Laravel UI)

routes/
└── web.php - Application routes
```

## License

This project is open-sourced software licensed under the MIT license.

