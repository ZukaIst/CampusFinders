
# CampusFinders

CS 174 — Server-Side Web Programming  
Team 2

## Project Overview

CampusFinders is a website that helps students
help each other find missing belongings.

The application allows SJSU students to publish
lost and found posts, search for belongings,
contact other students, and manage their own posts.

Spartans helping Spartans.

CampusFinders is an independent student project,
not an official university-operated service.

## Purpose of This Document

This README provides the central documentation
for the CampusFinders application.

It explains the project's functionality,
technologies, installation process, database
structure, security decisions, testing procedures,
deployment requirements, and known limitations.

## Development Option

Option 1 — Standalone PHP and JavaScript.

## Technologies

- HTML
- CSS
- JavaScript
- Bootstrap 5.3.3
- PHP
- PDO
- MySQL
- GitHub
- GitHub Desktop

## Features

### Authentication

- User registration
- User login
- User logout
- Secure password hashing
- PHP session management
- Show and hide password inputs

### Account Management

- Personal account settings
- View registered name
- View registered email
- Change account name
- Change password
- Forgot password
- Secure password reset links

### Lost and Found

- Create lost and found posts
- Browse posted items
- Search by keyword
- Filter by category
- Filter by location
- Filter by lost or found
- Filter by item status
- View individual item details
- View provided contact information

### My Posts

- View personal posts
- Edit personal posts
- Delete personal posts
- Mark items as returned

## System Requirements

- PHP 8.1 or newer
- PDO MySQL extension
- MySQL database
- Web browser
- Internet access for Bootstrap CDN
- Outgoing email service for password recovery

## Development Tools

- Visual Studio Code
- GitHub Desktop
- Local PHP development server
- MySQL
- FileZilla

## Installation

1. Clone the CampusFinders repository.

2. Open the project in Visual Studio Code.

3. Start your local MySQL server.

4. Create a database named campus_finders.

5. Import database.sql into the database.

6. Copy config.example.php to config.php.

7. Enter your local MySQL credentials.

8. Open the terminal inside the project folder.

9. Start the PHP development server:

       php -S localhost:8000

10. Open the following URL:

       http://localhost:8000

Never commit config.php to GitHub.

## Database Structure

The application uses two database tables.

### users

Stores registered account information.

Columns:

- id
- name
- email
- password
- reset_token
- reset_expires
- session_version
- created_at

### items

Stores lost and found item information.

Columns:

- id
- user_id
- name
- description
- type
- category
- location
- item_date
- contact_info
- status
- created_at
- updated_at

The user_id column references the id column
in the users table.

One user can create multiple posts.

Each post belongs to one registered user.

## Project Structure

    CampusFinders/
    ├── docs/
    │   ├── testing.md
    │   ├── contributions.md
    │   └── resources.md
    ├── images/
    │   ├── README.md
    │   └── sjsu-logo.png
    ├── .gitignore
    ├── config.example.php
    ├── config.php
    ├── database.sql
    ├── db.php
    ├── session.php
    ├── header.php
    ├── footer.php
    ├── index.php
    ├── details.php
    ├── register.php
    ├── login.php
    ├── logout.php
    ├── profile.php
    ├── forgot-password.php
    ├── reset-password.php
    ├── create-post.php
    ├── post-form.php
    ├── my-posts.php
    ├── edit.php
    ├── delete.php
    ├── resolve.php
    ├── style.css
    ├── main.js
    └── README.md

## File Responsibilities

| File | Purpose |
|---|---|
| index.php | Homepage, search and filters |
| details.php | Individual item information |
| register.php | User registration |
| login.php | User authentication |
| logout.php | End authenticated session |
| profile.php | Account settings |
| forgot-password.php | Request password recovery |
| reset-password.php | Set a new password |
| create-post.php | Publish a new post |
| post-form.php | Shared post form |
| my-posts.php | Manage personal posts |
| edit.php | Edit a personal post |
| delete.php | Delete a personal post |
| resolve.php | Mark an item as returned |
| session.php | Shared session and security functions |
| db.php | Shared database connection |
| database.sql | Database structure |
| header.php | Shared navigation |
| footer.php | Shared website footer |
| style.css | Shared visual design |
| main.js | Client-side interactions |

## Shared Programming Conventions

Database name:

    campus_finders

Database connection:

    $pdo

Session variables:

    $_SESSION["user_id"]
    $_SESSION["user_name"]
    $_SESSION["session_version"]
    $_SESSION["csrf_token"]

Item types:

- lost
- found

Database status values:

- open
- resolved

User-facing status labels:

- Active
- Returned

## Security

The application uses:

- PDO prepared statements
- Password hashing and verification
- PHP sessions
- Session ID regeneration
- Session version verification
- CSRF security tokens
- Server-side form validation
- Post ownership verification
- HTML output escaping
- Private database configuration
- Expiring password reset tokens

Passwords cannot be retrieved or displayed.

The deployed application should use HTTPS
and disable public PHP error reporting.

## Password Recovery

Password recovery uses a randomly generated,
single-use reset token.

Only the hashed token is stored in MySQL.

Reset links expire after 30 minutes.

Changing or resetting a password invalidates
older authenticated sessions.

Password recovery requires a functioning
outgoing email service.

Configure the website URL and authorized
sender email in config.php.

Email delivery must be tested on the server.

## Testing

Use fictional accounts and sample items.

Test both successful and unsuccessful operations.

Record actual results in:

    docs/testing.md

## Known Limitations

The application currently does not include:

- Item photo uploads
- Direct messaging
- University single sign-on
- University email verification
- Email address changes
- Reopening returned posts
- Automated item matching
- Pagination
- Comprehensive abuse and login rate limiting

Contact information provided in an active
post is publicly visible.

Users should not include sensitive information.

The application does not verify that registered
users are SJSU students.

Password recovery depends on the hosting
server's outgoing email configuration.

## GitHub Workflow

The project uses the following branches:

- main
- authentication
- reports
- interface

Before making changes:

1. Fetch the latest updates.
2. Update the local main branch.
3. Switch to the appropriate feature branch.
4. Incorporate necessary main branch changes.

After completing changes:

1. Save the files.
2. Test the application.
3. Review the changed files.
4. Write a descriptive commit message.
5. Commit and push changes.
6. Create a pull request when appropriate.

## Team Contributions

Actual team contributions are recorded in:

    docs/contributions.md

## External Resources

Libraries, tutorials, code examples, visual assets,
and external development assistance are recorded in:

    docs/resources.md

## Deployment

The application is intended to be deployed
to the instructor's PHP and MySQL server.

Deployment requires:

- A compatible PHP environment
- PDO MySQL support
- A MySQL database
- Correct database credentials
- An authorized outgoing email service
- HTTPS configuration

The server must have its own config.php file.

Do not expose private configuration files,
Git history, SQL files, or development
documentation through the public website.

## Project Status

Implementation prepared.

Functional testing and deployment are pending.
