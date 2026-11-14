# Tasks for Today Management System

A CodeIgniter 4 task-management application developed for IT0049 Technical Summative Assessment 2.

## Features

- Welcome page showing only today's tasks
- Complete task list showing all tasks ordered by date
- Profile page showing one demo user
- About page identifying the developer
- MySQL database integration using CodeIgniter models
- Date-based task filtering
- Login and logout authentication
- Validated task creation and editing
- Soft deletion through task archiving

## Pages

- `/` - Tasks for Today
- `/tasks` - Complete Task List
- `/profile` - User Profile
- `/about` - About the Developer
- `/login` - Login page
- `/tasks/new` - New task page for authenticated users

## Demo Account

- Username: `laenrera`
- Password: `password123`

## Database Setup

1. Create a MySQL database named `tsa2_tasks`.
2. Import the `tsa2_tasks.sql` file into the database.
3. Configure the database connection in the `.env` file.
4. Make sure Apache and MySQL are running.
5. Open the application at:

http://localhost/IT0049-Enrera/tsa2_project/public/

For an existing TSA1 database, import the updated `tsa2_tasks.sql` file, or run the TSA2 migration and seeder using:

```bash
php spark migrate
php spark db:seed Tsa2Seeder
```
