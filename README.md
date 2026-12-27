# CS Graduate Students Progress-Tracker Portal

A web portal for UTEP administrators, supervisors, and Computer Science graduate students to manage their research products and milestones.

Built by **Los Informaticos** for CS 4342 Database Management, The University of Texas at El Paso, Spring 2026.

## Features

- Account creation and login
- CRUD operations for students, supervisors, administrators, research products, milestones, deadlines, defenses and comments
- Reports:
  - **Student report:** profile, milestones and research products (currently fixed to the username `harryp`)
  - **Student salaries:** base pay, seniority bonus and total, from a stored procedure
  - **Upcoming deadlines:** students with milestone deadlines after today, with comments
  - **Venue report:** publication counts by venue and type

## Tech stack

- PHP 
- MySQL or MariaDB
- HTML, CSS and Bootstrap 4.5 (loaded from a CDN)

## Setup

### 1. Requirements

A web server with PHP and `mysqli`, and a MySQL database (for example XAMPP, or the UTEP CS servers).

### 2. Create the database

The schema script and stored procedure are **not included in this repository**. Create these before running the app. The columns below are those the code uses; types, keys and constraints are not listed.

| Table | Columns |
|---|---|
| `User` | Uusername, Upassword |
| `student` | Sid, SfirstName, SmiddleName, SlastName, Semail, Sgpa, Sprogram, Syear_in_program, Sclassification, Susername, Spassword, SUemail, APhone |
| `Supervisor` | SUemail, SUphone, SUname, SUtitle, SUrole, SUlab |
| `administrator` | APhone, AEmail, AName, ATitle, AUsername, APassword |
| `Product` | PID, PPublication_Title, PVenue, PType, PDate_Of_Presentation, PStatus, Sid |
| `Milestone` | MName, MDate, MQualifying_exam, MReminders_per_semester, MCoursework, Sid, SUemail |
| `MDeadlines` | Mname, MDeadline |
| `MDefenses` | Mname, MDefense |
| `MComments` | Mname, MComment |

The salary report also needs a procedure named `CalculateAllStudentSalaries()` that returns `StudentID`, `FirstName`, `LastName`, `Classification`, `Year`, `BasePay`, `SeniorityBonus` and `TotalSalary`.

**Table name case:** the code spells some table names in different cases (such as `student` and `STUDENT`). On Linux, MySQL treats these as different tables by default, so some pages may fail. Use consistent names, or set `lower_case_table_names=1` when initializing the server.

### 3. Configure the connection

Replace the placeholders in `config.php`:

```php
$host     = "PLACEHOLDER_HOST";
$db       = "PLACEHOLDER_DB";
$username = "PLACEHOLDER_USERNAME";
$password = "PLACEHOLDER_PASSWORD";
```

Do not commit real credentials.

### 4. Run

Place the `DatabaseProject` folder in your web server's document root (keep the folder name, since the home page links to it), then open:

```
http://localhost/DatabaseProject/index_home.html
```

Create an account, sign in, and pick a section from the main menu. Deadlines, defenses and comments are under **Milestone Menu**.

## Project structure

```
DatabaseProject/
├── index_home.html      Home page
├── index.php            Login
├── create_user.php      Account registration
├── menu.php             Main menu
├── config.php           Database connection
├── validate_session.php Login check
├── style_home.css       Home page stylesheet
├── administratorCode/   Administrator pages
├── studentsCode/        Student pages and reports
├── supervisorsCode/     Supervisor pages
├── productCode/         Product pages and venue report
├── Milestone/           Milestone pages and deadline report
├── Deadlines/           Deadline pages
├── Defenses/            Defense pages
└── Comments/            Comment pages
```

## Known limitations

This is a course project and is **not safe for public deployment**:

- SQL queries are built from user input, so they are open to SQL injection.
- Passwords are stored in plain text.
- Anyone can register, and there are no user roles.

## Authors and Acknowledgements

Starter code by the CS 4342 instruction team, with contributions from L. Garnica and K. Apodaca. The home page template is originally by [GreatStack](https://www.youtube.com/watch?v=PgAZ8KzfhO8).

Team contributors named in the source files: Mia Villela, Carlos Marin, Fernando Alvarado and Anali Bailey.
