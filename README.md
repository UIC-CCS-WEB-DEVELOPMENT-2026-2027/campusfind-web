# CampusFind
### Campus Lost and Found Platform

[**Live Demo: View CampusFind on Vercel**](https://frontend-sage-one-26.vercel.app/)

---

## 1. Project Overview

CampusFind is a campus lost-and-found platform designed to help students and faculty reconnect with their missing belongings.

Instead of relying on scattered social media posts, group chats, or physical announcements, CampusFind provides a centralized platform where users can browse lost and found reports, search for items, submit reports, and communicate with other users through contact requests.

The system aims to make campus lost-and-found reporting more organized, accessible, and convenient.

### The Team

- Caban
- Antonio
- Khee
- Larutin
- Villaquer

## 2. Key Features

### Lost and Found Listings
- Browse lost and found item reports.
- Search using item names, categories, locations, and descriptions.
- Filter listings by category and location.
- Filter reports by date range.
- View detailed information about reported items.
- Browse listings using pagination.

### Reporting and Contact Workflow
- Submit lost item reports.
- Submit found item reports.
- Manage personal reports.
- Send contact requests regarding reported items.
- Exchange messages through conversations.
- Track report and contact request statuses.

### Authentication
- Register using the regular registration form.
- Sign in using an email and password.
- Sign in using Google OAuth with UIC account validation.
- Maintain authenticated sessions.
- Sign out of the application.

### User Interface
- Responsive navigation and layouts.
- Search and filtering controls.
- Item detail views.
- Report management dashboard.
- Status indicators and empty search states.

## 3. Technology Stack

| Component | Technology |
|---|---|
| Frontend | React.js |
| Frontend Build Tool | Vite |
| Programming Language | JavaScript / JSX |
| Styling | CSS |
| Backend | Laravel 13 |
| Backend Language | PHP 8.3+ |
| Authentication | Laravel Sanctum |
| Google Authentication | Laravel Socialite |
| Database | MySQL |
| Dependency Management | Composer and npm |
| Version Control | Git and GitHub |
| Deployment | Vercel |

## 4. Project Structure

```text
campusfind-web/
│
├── backend/
│   ├── app/
│   │   ├── Http/
│   │   │   └── Controllers/
│   │   └── Models/
│   ├── config/
│   ├── database/
│   │   ├── migrations/
│   │   ├── factories/
│   │   └── seeders/
│   ├── routes/
│   ├── storage/
│   ├── tests/
│   ├── .env.example
│   ├── composer.json
│   └── artisan
│
├── frontend/
│   ├── public/
│   ├── src/
│   │   ├── components/
│   │   └── lib/
│   ├── package.json
│   └── vite.config.js
│
├── .gitignore
└── README.md
```

The project is divided into two main applications:

- `frontend/` contains the React user interface.
- `backend/` contains the Laravel API, authentication, database logic, and application services.

---

# 5. Installation and Setup Guide

Follow these instructions to run CampusFind on a new computer.

The following guide primarily uses Windows PowerShell and Laragon. Other local PHP/MySQL environments can also be used.

## 5.1. Required Software

Install the following before setting up the project:

| Software | Requirement / Purpose |
|---|---|
| Git | Clone and update the repository |
| PHP | Version 8.3 or newer |
| Composer | PHP dependency manager |
| Node.js | Compatible with the installed Vite version |
| npm | Installed with Node.js |
| MySQL | MySQL 8.x recommended |
| Laragon or XAMPP | Local development environment |
| Visual Studio Code | Recommended code editor |

### Verify the installations

Open PowerShell and execute:

```powershell
git --version
php -v
composer -V
node -v
npm -v
```

If a command is not recognized, verify that the software is installed and its executable directory is included in the system PATH.

## 5.2. Clone the GitHub Repository

Open PowerShell and navigate to your preferred projects directory.

Example:

```powershell
cd G:\Projects
```

Clone the repository:

```powershell
git clone https://github.com/UIC-CCS-WEB-DEVELOPMENT-2026-2027/campusfind-web.git
```

Enter the project directory:

```powershell
cd campusfind-web
```

Make sure you are using the latest main branch:

```powershell
git switch main
git pull origin main
```

## 5.3. Create the MySQL Database

CampusFind uses MySQL to store accounts, item reports, contact requests, and messages.

### Using Laragon

1. Open Laragon.
2. Start the MySQL service.
3. Open the database management tool, such as HeidiSQL or phpMyAdmin.
4. Create a new database.

Use the following database name:

```text
campusfind_db
```

Each developer should create their own local database. They do not need to download or copy another developer's database.

### Using MySQL directly

You can also create the database using the MySQL command line:

```sql
CREATE DATABASE campusfind_db;
```

## 5.4. Configure the Laravel Backend

Open a new PowerShell terminal.

Navigate to the backend:

```powershell
cd G:\Projects\campusfind-web\backend
```

### Step 1: Install backend dependencies

```powershell
composer install
```

Composer installs the PHP packages specified in `composer.lock`.

### Step 2: Create the environment file

Copy the example environment file:

```powershell
Copy-Item .env.example .env
```

The `.env` file contains local application settings and database credentials.

Do not upload this file to GitHub.

### Step 3: Configure database credentials

Open `backend/.env` using Visual Studio Code.

Find the database configuration:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=campusfind_db
DB_USERNAME=root
DB_PASSWORD=
```

Update the username and password according to your local MySQL configuration.

For example, if your MySQL root account has a password, enter it under `DB_PASSWORD`.

### Step 4: Generate the application key

Run:

```powershell
php artisan key:generate
```

This generates the Laravel application encryption key.

### Step 5: Run database migrations and seeders

Run:

```powershell
php artisan migrate --seed
```

This command:

- Creates the database tables.
- Applies the project's migrations.
- Executes the database seeders.
- Inserts available sample development data.

**Important:** Run this command only after configuring the correct database connection.

For a new local database, this creates the required schema without needing another developer's database export.

Do not use `migrate:fresh` on a database containing data you want to preserve.

### Step 6: Create the storage link

Run:

```powershell
php artisan storage:link
```

This allows publicly accessible uploaded files to be served through Laravel's public storage directory.

### Step 7: Clear cached configuration

Run:

```powershell
php artisan config:clear
```

The Laravel backend is now configured.

---

## 5.5. Configure Google OAuth Authentication

CampusFind supports Google authentication through Laravel Socialite.

Google OAuth requires credentials from a Google Cloud project.

Open:

https://console.cloud.google.com/

### Step 1: Configure an OAuth client

Create or use an authorized Google Cloud project and configure an OAuth client with the Web application type.

### Step 2: Configure authorized URLs

Add the following authorized JavaScript origin:

```text
http://localhost:5173
```

Add the following authorized redirect URI:

```text
http://localhost:8000/auth/google/callback
```

These URLs must match the local application configuration.

### Step 3: Configure backend environment variables

Open `backend/.env` and configure:

```env
FRONTEND_URL=http://localhost:5173

GOOGLE_CLIENT_ID=your_google_client_id
GOOGLE_CLIENT_SECRET=your_google_client_secret
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

Replace the placeholder values with the actual OAuth credentials.

### Step 4: Configure Google account access

Make sure the Google OAuth consent configuration and test-user access allow the accounts being used for testing.

CampusFind validates UIC Google accounts. Having valid Google credentials alone does not guarantee that an account will be accepted by the application's UIC account validation.

### Important Security Notes

- Never commit Google client secrets to GitHub.
- Never place OAuth secrets in frontend source code.
- Do not share `.env` files publicly.
- Use secure channels when distributing development credentials.
- Production OAuth credentials and callback URLs must be configured separately from local development.

If Google OAuth is not configured, the regular registration and email/password login features can still be tested.

---

# 6. Configure the React Frontend

Open another PowerShell terminal.

Navigate to the frontend directory:

```powershell
cd G:\Projects\campusfind-web\frontend
```

### Step 1: Install dependencies

Run:

```powershell
npm ci
```

This installs the dependencies using the committed `package-lock.json`.

### Step 2: Configure the API URL if necessary

The frontend defaults to:

```text
http://localhost:8000
```

If your backend runs at another address, create `frontend/.env`:

```env
VITE_API_URL=http://localhost:8000
```

Restart the frontend development server after changing environment variables.

Do not put private credentials in frontend environment variables because Vite exposes `VITE_` variables to browser code.

---

# 7. Running CampusFind

Both applications must be running simultaneously.

## Terminal 1: Start Laravel Backend

Open PowerShell:

```powershell
cd G:\Projects\campusfind-web\backend

php artisan serve
```

The backend should be accessible at:

```text
http://localhost:8000
```

## Terminal 2: Start React Frontend

Open another PowerShell window:

```powershell
cd G:\Projects\campusfind-web\frontend

npm run dev
```

The frontend should be accessible at:

```text
http://localhost:5173
```

## Open CampusFind

Visit:

http://localhost:5173

You should now be able to access the application.

---

# 8. Database and Sample Data

CampusFind uses MySQL for persistent application data.

The database includes the application's required tables for:

- User accounts.
- Lost and found reports.
- Contact requests.
- Contact messages.
- Laravel authentication sessions and supporting framework data.

### Database migrations

Migrations define the database structure and allow each developer to create the same schema locally.

To check migration status:

```powershell
php artisan migrate:status
```

To apply pending migrations:

```powershell
php artisan migrate
```

### Database seeders

Seeders insert sample development data.

To execute the seeders again:

```powershell
php artisan db:seed
```

The current database seeder creates sample users and reports using Laravel factories.

The sample account password is configured by the project's user factory. The shared development password documented for the sample accounts is:

```text
password
```

Use sample accounts for local development only.

Do not use sample credentials for real accounts or production deployments.

### Important database distinction

Each developer has an independent database.

For example:

- Developer A creates a report on their local computer.
- Developer B will not automatically see that report.
- Both developers can use the same application code while maintaining separate local data.

---

# 9. Common Troubleshooting

### Problem: PHP is not recognized

**Possible cause:** PHP is not included in the system PATH.

**Solution:**

Use Laragon's terminal or add the PHP executable directory to PATH.

Then verify:

```powershell
php -v
```

### Problem: Composer install fails

**Possible causes:**

- Incompatible PHP version.
- Missing PHP extensions.
- Network or package download problems.

**Solution:**

Verify the PHP version:

```powershell
php -v
```

Check required extensions:

```powershell
php -m
```

Then retry:

```powershell
composer install
```

### Problem: MySQL connection error

**Possible causes:**

- MySQL is not running.
- Incorrect database name.
- Incorrect username or password.
- Incorrect database port.

**Solution:**

1. Start MySQL in Laragon or XAMPP.
2. Verify that `campusfind_db` exists.
3. Check the `DB_` settings in `backend/.env`.
4. Clear cached configuration:

```powershell
php artisan config:clear
```

### Problem: Frontend cannot connect to Laravel

**Possible causes:**

- Laravel server is not running.
- Incorrect API URL.
- Incorrect local port.

**Solution:**

Start the Laravel backend:

```powershell
php artisan serve
```

Verify that the frontend uses:

```text
http://localhost:8000
```

### Problem: Google login returns an error

**Possible causes:**

- Incorrect Google Client ID.
- Incorrect Client Secret.
- Incorrect redirect URI.
- Google OAuth consent configuration does not allow the account.
- Account does not pass UIC validation.

**Solution:**

Check the OAuth settings in Google Cloud Console and the corresponding variables in `backend/.env`.

### Problem: Uploaded images do not appear

Run:

```powershell
php artisan storage:link
```

Also verify that the Laravel storage directory is writable.

### Problem: Frontend dependencies are missing

Navigate to `frontend/` and run:

```powershell
npm ci
```

---

# 10. Git Collaboration Guide

All developers should work with the shared GitHub repository.

Repository:

https://github.com/UIC-CCS-WEB-DEVELOPMENT-2026-2027/campusfind-web

### Get the latest changes

Before starting development:

```powershell
git switch main
git pull origin main
```

### Create a feature branch

Avoid directly modifying the shared `main` branch.

Example:

```powershell
git switch -c feature/your-feature-name
```

### Stage and commit changes

```powershell
git add .
git commit -m "Describe your changes"
```

### Push your branch

```powershell
git push -u origin feature/your-feature-name
```

### Create a Pull Request

1. Open the repository on GitHub.
2. Select your pushed branch.
3. Create a Pull Request.
4. Set the base branch to `main`.
5. Describe the changes made.
6. Request review from a groupmate.
7. Merge after review and successful testing.

### Collaboration reminders

- Always pull the latest `main` before starting new work.
- Use separate branches for individual features.
- Do not commit `.env` files.
- Do not commit `vendor/` or `node_modules/`.
- Avoid changing another developer's work without coordination.
- Test your changes before opening a Pull Request.
- Resolve merge conflicts carefully and test the affected features afterward.

---

# 11. Testing the Application

After installation, developers should verify the backend and frontend.

### Backend tests

From the `backend/` directory:

```powershell
php artisan test
```

### Frontend production build

From the `frontend/` directory:

```powershell
npm run build
```

A successful build indicates that Vite was able to compile the frontend.

### Manual testing checklist

- [ ] Homepage loads successfully.
- [ ] Lost and found reports are displayed.
- [ ] Search and filters work.
- [ ] User registration works.
- [ ] Regular login works.
- [ ] Google login works with an authorized UIC account.
- [ ] Logout works.
- [ ] Users can submit reports.
- [ ] Users can manage their reports.
- [ ] Contact requests work.
- [ ] Conversations and messages work.
- [ ] Uploaded item images display correctly.

---

# 12. Important Security and Development Notes

- Keep database credentials private.
- Never upload `.env` files.
- Never publish Google OAuth client secrets.
- Use secure credentials for all accounts.
- Do not use development seed accounts in production.
- Do not run destructive database commands on databases containing important information.
- Configure separate credentials and callback URLs for production.
- Review authentication, privacy, and access controls before any real-world deployment.

## 13. Project Scope and Future Improvements

Potential future improvements include:

- Notifications for contact requests and report updates.
- Administrative moderation tools.
- Improved ownership verification.
- More comprehensive account management.
- Production monitoring and backup procedures.
- Additional security and privacy controls.

## 14. Disclaimer

CampusFind is an academic prototype and is not an official university lost-and-found service unless formally adopted by the institution.

The application is provided for educational and demonstration purposes. Listing information may be incomplete, outdated, or unverified. Users should verify ownership before arranging item returns.

The development team does not guarantee that listed items will be found, returned, or successfully claimed.

---

**CampusFind Development Team**

*Making campus lost-and-found reporting more organized and accessible.*
