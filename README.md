# CampusFind

**Campus Lost and Found Platform**

[**Live Demo: View CampusFind on Vercel**](https://campusfind-web-swart.vercel.app/](https://frontend-sage-one-26.vercel.app/)

> **AI Disclosure:** Parts of this project's codebase and README documentation were developed with the assistance of Artificial Intelligence tools. AI was used to support development, code generation, UI/UX design, debugging, and documentation. The final implementation and project decisions remain subject to the team's review and verification.

---

## Overview

CampusFind addresses a common problem in university life: **reconnecting people with their lost belongings**. Students and faculty may struggle to find missing items or return found belongings when reports are scattered across social media posts, group chats, and physical lost-and-found desks.

CampusFind provides a centralized platform where campus community members can browse lost and found reports, search by keywords, filter listings by category and location, and submit reports about lost or found items. Users can view item details and use the platform's contact request workflow to help coordinate the return of belongings.

The project aims to make campus lost-and-found reporting more organized, accessible, and convenient while encouraging users to verify ownership before returning an item.

### The Team

- Caban
- Antonio
- Khee
- Larutin
- Villaquer

---

## Key Features

### Lost and Found Listings

- **Browse Item Reports:** View reported lost and found belongings on the campus board.
- **Keyword Search:** Search for items using their names, categories, locations, or descriptions.
- **Category and Location Filters:** Narrow down listings to find relevant reports more easily.
- **Date Range Filtering:** Filter reports by age, including reports from the past week, two weeks, three weeks, one month, or older.
- **Item Details:** Open individual reports to view additional information about an item.
- **Pagination:** Browse listings in manageable groups rather than displaying every item on one page.

### Reporting and Contact Workflow

- **Lost Item Reporting:** Submit a report for an item that has gone missing.
- **Found Item Reporting:** Submit a report for an item found on campus.
- **Report Management:** Signed-in users can access their dashboard to manage their reports.
- **Contact Requests:** Use the contact request workflow to coordinate with the person associated with a report.
- **Report Status Tracking:** Display relevant statuses to help users understand the progress of a report.

### User Interface and Accessibility

- **Responsive Interface:** Organizes the dashboard, search tools, listings, and report forms into a consistent interface.
- **Status Indicators:** Distinguishes lost and found items and displays applicable report statuses.
- **Empty Search State:** Provides feedback when no reports match the current search or filters.
- **Filter Reset:** Allows users to clear filters and return to the full set of listings.

---

## Tech Stack and Design System

- **Frontend Framework:** React.js
- **Development and Build Tool:** Vite
- **Programming Language:** JavaScript (JSX)
- **Styling:** CSS
- **Backend API:** Laravel with Sanctum session authentication.
- **Data Storage:** MySQL for accounts, reports, contact requests, and messages.
- **Photo Storage:** Laravel public storage for uploaded report photos.
- **Version Control:** Git and GitHub
- **Deployment:** Vercel

### Design Approach

CampusFind uses a component-based design to organize the interface and make individual features easier to maintain.

- **Navigation:** Provides access to the main areas of the application.
- **Dashboard:** Displays the campus board, search bar, filters, item cards, and pagination.
- **Reusable Components:** Separates features such as item details, report forms, and date filtering into individual components.
- **Consistent Styling:** Uses shared CSS and component-specific styles to maintain a consistent visual experience.

---

## Project Structure

The frontend and backend are kept in separate top-level folders:

```text
campusfind-web/
├── frontend/               # React and Vite application
│   ├── public/
│   ├── src/
│   ├── package.json
│   └── vite.config.js
├── backend/                # Laravel application
├── .gitignore
└── README.md
```

Run the frontend commands from its directory:

```sh
cd frontend
npm ci
npm run dev
```

Run the backend from a second terminal. First create the MySQL database named `campusfind_db`, then configure `backend/.env` with your local MySQL credentials:

```powershell
cd backend
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

The frontend defaults to `http://localhost:8000` for its API. Override this with `VITE_API_URL` in `frontend/.env` if needed. Keep `.env` files and database credentials private.

---

## Data Management

CampusFind sends authentication and application data to the Laravel backend.

- **Accounts:** Registration and sign-in use Laravel authentication; passwords are hashed by Laravel and sessions are held by the server.
- **Reports:** Reports, owners, statuses, and listing visibility are stored in MySQL.
- **Photos:** Uploaded item photos are stored by Laravel's public filesystem; the database stores their paths.
- **Conversations:** Contact requests, messages, and outcomes are stored in MySQL.
- **Demo Data:** `php artisan db:seed` inserts sample users and reports. The sample accounts use the shared password `password`; use them only for local development.

> This is an academic prototype. Seeded reports are fictional; users should verify ownership before arranging item returns. Production deployment still requires a security and privacy review, secure production configuration, and appropriate operational controls.

---

## Project Scope and Future Development

The current version persists the main account, report, and conversation flows. Additional development may be needed before the platform can be used as a fully operational campus-wide service.

Potential improvements include:

- **Notifications:** Notify users about relevant contact requests and report updates.
- **Administrative Tools:** Provide authorized campus personnel with tools to moderate reports and manage the lost-and-found process.
- **Enhanced Verification:** Introduce stronger procedures for verifying ownership and preventing fraudulent claims.
- **Production Readiness:** Add deployment-specific security settings, monitoring, backups, and privacy controls.

---

## Disclaimer

CampusFind is an academic prototype and is not an official university lost-and-found service unless formally adopted by the institution. The application is provided for demonstration and educational purposes. Listing information may be incomplete, outdated, or unverified. Users are responsible for exercising caution when communicating with others and arranging item returns. Do not publish passwords, sensitive personal information, or confidential details in reports or messages.

The development team does not guarantee that listed items will be found, returned, or successfully claimed. Any future production deployment should include appropriate security, privacy, data protection, and verification measures.
