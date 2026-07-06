# Campus Issue Resolution Portal

A full-stack PHP + MySQL web app for students to raise campus issues and track their
resolution, with a separate admin dashboard for managing them.

## Features

- Student registration & login (passwords hashed with `password_hash`/bcrypt)
- Session-based authentication with role separation (student / admin)
- Students can submit issues (category, title, description) and view live status
- Admin dashboard lists all issues, filterable by status, with inline forms to
  update status and add remarks
- All database queries use **prepared statements** (mysqli) to prevent SQL injection
- User input is escaped with `htmlspecialchars` to prevent XSS

## Project Structure

```
campus-issue-portal/
├── config/
│   └── db.php              # Database connection settings
├── includes/
│   └── functions.php        # Session helpers, sanitization, redirects
├── student/
│   ├── dashboard.php        # Submit issues + view own issues
│   └── submit_issue.php     # Handles issue submission (POST)
├── admin/
│   ├── dashboard.php        # View/filter all issues
│   └── update_issue.php     # Handles status/remarks updates (POST)
├── css/
│   └── style.css
├── sql/
│   └── schema.sql            # Database schema
├── index.php                 # Redirects based on login/role
├── register.php
├── login.php
└── logout.php
```

## Setup

1. **Create the database**
   ```bash
   mysql -u root -p < sql/schema.sql
   ```

2. **Configure the connection** — edit `config/db.php` with your MySQL
   host/username/password.

3. **Serve the app** — point Apache/Nginx (or PHP's built-in server) at the
   project root:
   ```bash
   php -S localhost:8000
   ```
   Then visit `http://localhost:8000`.

4. **Create an admin account**
   - Register a normal account through the UI at `/register.php`
   - Promote it to admin directly in the database:
     ```sql
     UPDATE users SET role = 'admin' WHERE email = 'your-admin@example.com';
     ```
   - Log back in — you'll now land on the admin dashboard.

## Notes / Possible Extensions

- Add email notifications when an issue's status changes.
- Add pagination if issue volume grows large.
- Add file/photo attachments to issue submissions.
- Add a "reopen issue" action for students on resolved issues they're unhappy with.
- CSRF tokens are not included — recommended if deploying beyond a local/class project.
