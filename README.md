# Book Management System

A simple Book Management System built with Laravel and Filament for rapid development.

## Features

- **Author Management**: Create, read, update, and delete authors with name and biography
- **Book Management**: Manage books with title, description, and author relationship
- **Relationship Management**: Books belong to authors, authors have many books
- **Clean Admin Interface**: Filament-powered admin panel with Tailwind CSS
- **User Authentication**: Secure admin access to the dashboard
- **Navigation Grouping**: Resources organized under "Library Management"

## Installation

1. **Clone and Setup**
   \`\`\`bash
   composer create-project laravel/laravel book-management
   cd book-management
   \`\`\`

2. **Install Filament**
   \`\`\`bash
   composer require filament/filament:"^3.0"
   php artisan filament:install --panels
   \`\`\`

3. **Create Models and Migrations**
   \`\`\`bash
   php artisan make:model Author -m
   php artisan make:model Book -m
   \`\`\`

4. **Create Filament Resources**
   \`\`\`bash
   php artisan make:filament-resource Author --generate
   php artisan make:filament-resource Book --generate
   \`\`\`

5. **Setup Database**
   - Copy `.env.example` to `.env`
   - Configure your database settings
   - Run migrations:
   \`\`\`bash
   php artisan migrate
   \`\`\`

6. **Create Admin User**
   \`\`\`bash
   php artisan make:filament-user
   \`\`\`

7. **Seed Sample Data (Optional)**
   \`\`\`bash
   php artisan db:seed
   \`\`\`

8. **Start Development Server**
   \`\`\`bash
   php artisan serve
   \`\`\`

## Usage

1. Visit `http://localhost:8000/admin` to access the Filament admin panel
2. Login with your admin credentials
3. Navigate to "Library Management" section
4. Manage Authors and Books through the intuitive interface

## Key Features

### Author Resource
- Name and biography fields
- Books count display
- Full CRUD operations

### Book Resource
- Title and description fields
- Author selection dropdown with search
- Ability to create new authors inline
- Author filter in table view
- Relationship display

### Navigation
- Both resources grouped under "Library Management"
- Clean, organized sidebar navigation
- Responsive design

## Database Structure

### Authors Table
- `id` (Primary Key)
- `name` (String, Required)
- `biography` (Text, Nullable)
- `timestamps`

### Books Table
- `id` (Primary Key)
- `title` (String, Required)
- `description` (Text, Nullable)
- `author_id` (Foreign Key to authors table)
- `timestamps`

## Relationships

- **Author** has many **Books**
- **Book** belongs to **Author**

## Technologies Used

- **Laravel 10+**: PHP framework
- **Filament 3**: Admin panel builder
- **Tailwind CSS**: Styling (via Filament)
- **MySQL**: Database
- **Eloquent ORM**: Database relationships

## Customization

The system is built for rapid development and easy customization. You can:

- Add more fields to models
- Create additional relationships
- Customize form layouts
- Add validation rules
- Implement custom actions
- Add more resource types

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
