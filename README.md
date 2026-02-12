# Integrated Green Campus Management System (IGCMS)

A simple web-based system for managing:
✔ Energy Usage
✔ Waste Records
✔ Plantation Records
✔ Basic Dashboard

## 1. Features
- Admin & Staff Login
- Add energy, waste, and plantation entries
- Students view reports
- Simple tables and summary dashboard
- PHP + MySQL backend

## 2. Technology Stack
| Layer | Technology |
| :--- | :--- |
| Frontend | HTML, CSS, JavaScript |
| Backend | PHP |
| Database | MySQL |
| Server | XAMPP / Localhost |

## 3. Installation Steps
### Step 1: Clone Repository
```bash
git clone https://github.com/Ajitha0005/Green_Campus.git
cd Green_Campus
```

### Step 2: Setup Environment File
Copy `.env.example` → `.env` and update DB details.

### Step 3: Import Database
1. Open phpMyAdmin
2. Create database: `igcms_db`
3. Import the file: `database/igcms.sql`

### Step 4: Start Server
1. Start Apache & MySQL in XAMPP
2. Open: `http://localhost/Green_Campus/client/login.html`

## 4. Project Structure
Explains client/server separation.
- `client/` – UI
- `server/` – PHP backend
- `database/` – SQL dump

## 5. Branching Strategy
Use GitHub Flow (Simple & Best for Student Projects)
- **main branch**: Stable, Always deployable
- **feature branches**: 
    - `feature/login-system`
    - `feature/energy-module`
    - `feature/waste-tracking`
    - `feature/plantation-module`

### Rules:
- Never push directly to `main`
- Every feature → separate branch
- Merge only through Pull Requests
- One feature per commit group

## 6. Contribution Guide
1. Create a feature branch
2. Commit small changes
3. Push to GitHub
4. Create Pull Request

## 7. Project Boilerplate Setup (GitHub & Code Structure)
### 7.1 GitHub Repository Setup
- A GitHub repository is created to maintain version control.
- The project is divided into client (frontend) and server (backend) folders.
- Environment variables are stored in a `.env` file for secure DB configuration.

### 7.2 Folder Structure
The project follows a clean separation of concerns:
- `client/` → Responsible for UI components
- `server/` → PHP backend logic & DB queries
- `database/` → SQL scripts

### 7.3 Environment Variable Configuration
A `.env.example` file is included for developers to configure:
- `DB_HOST`
- `DB_USER`
- `DB_PASSWORD`
- `DB_NAME`

### 7.4 .gitignore
A `.gitignore` file is added to prevent pushing:
- `.env`
- log files
- system files
- dependencies

### 7.5 Initial Documentation (README.md)
The README contains:
- Project overview
- Installation steps
- Environment setup
- XAMPP configuration
- How to run the system

### 7.6 GitHub Branching Strategy
The project uses GitHub Flow:
- `main` – stable release
- `feature/*` – new modules
- PR review before merging
- No direct commits to `main`

---
*Developed for Integrated Green Campus Management.*
