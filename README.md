# 🚀 Tasko

A simple, secure task manager built with Laravel + Blade where each user can create, view, update, and delete their own tasks.

## Features

- **User Authentication**: Register and login using Laravel Breeze
- **Task Management**: Create, read, update, and delete tasks
- **User Security**: Users can only access their own tasks
- **Modern UI**: Clean and responsive interface built with Tailwind CSS
- **Task Status**: Pending/Done with inline toggle buttons
- **Dashboard**: Overview with totals, done, pending, and recent tasks

## Requirements

- PHP 8.2 or higher
- Composer
- Node.js and npm
- SQLite (or MySQL/PostgreSQL)

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd task-manager
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Set up environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure database**
   - For SQLite: Create `database/database.sqlite` file
   - For MySQL/PostgreSQL: Update `.env` file with database credentials

6. **Run migrations**
   ```bash
   php artisan migrate
   ```

7. **Build frontend assets**
   ```bash
   npm run build
   ```

8. **Start the development server**
   ```bash
   php artisan serve
   ```

## Usage

1. **Register/Login**: Visit `http://localhost:8000/register` to create an account or `http://localhost:8000/login` to sign in
2. **Dashboard**: View totals and recent tasks
3. **Tasks**: Use the Tasks navbar link to manage tasks
4. **Create Tasks**: Add new tasks with title, description, and status
5. **Edit/Delete**: Modify or remove existing tasks
6. **Status Toggle**: In list/detail, click “Mark Done/Pending” to switch status

## Database Schema

### Users Table
- `id` (Primary Key)
- `name`
- `email`
- `password`
- `email_verified_at`
- `remember_token`
- `created_at`
- `updated_at`

### Tasks Table
- `id` (Primary Key)
- `title` (Required)
- `description` (Optional)
- `status` (Enum: 'pending', 'done')
- `user_id` (Foreign Key to users table)
- `created_at`
- `updated_at`

## Security Features

- **Authentication**: Laravel Breeze provides secure user authentication
- **Authorization**: TaskPolicy ensures users can only access their own tasks
- **CSRF Protection**: All forms include CSRF tokens
- **Input Validation**: Server-side validation for all task inputs
- **SQL Injection Protection**: Eloquent ORM with parameterized queries

## File Structure

```
app/
├── Http/Controllers/
│   ├── TaskController.php    # Task CRUD operations
│   └── Auth/                 # Authentication controllers
├── Models/
│   ├── Task.php             # Task model with relationships
│   └── User.php             # User model with task relationship
├── Policies/
│   └── TaskPolicy.php       # Authorization policies
└── Providers/

resources/views/
├── tasks/
│   ├── index.blade.php      # Task listing
│   ├── create.blade.php     # Create task form
│   ├── edit.blade.php       # Edit task form
│   └── show.blade.php       # Task details
├── layouts/
│   ├── app.blade.php        # Main layout
│   └── navigation.blade.php # Navigation menu
└── dashboard.blade.php      # Dashboard with statistics

routes/
├── web.php                  # Web routes including tasks
└── auth.php                 # Authentication routes

database/migrations/
├── create_users_table.php   # Users table migration
└── create_tasks_table.php   # Tasks table migration
```

## API Endpoints

| Method | URI | Description |
|--------|-----|-------------|
| GET | `/tasks` | List all user's tasks |
| GET | `/tasks/create` | Show create task form |
| POST | `/tasks` | Store new task |
| GET | `/tasks/{task}` | Show specific task |
| GET | `/tasks/{task}/edit` | Show edit task form |
| PUT/PATCH | `/tasks/{task}` | Update task |
| DELETE | `/tasks/{task}` | Delete task |

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
