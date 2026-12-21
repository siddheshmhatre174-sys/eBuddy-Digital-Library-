# eBuddy – College E-Library Management System

eBuddy is a web-based College E-Library Management System developed to provide students with easy access to academic resources and digital learning materials. The platform allows students to explore study materials, previous year question papers, PDF resources, and online educational courses through a centralized interface.

The system includes separate dashboards for students and administrators, making it easier to access learning resources and manage academic content.

## Features

### Student Module
- Student registration and login.
- Dedicated student dashboard.
- Browse and access academic study materials.
- Filter study materials by department, class, and material type.
- Access previous year question papers and PDF resources.
- Explore department-wise online courses.
- Watch educational videos through YouTube integration.
- View and update profile information.
- Submit feedback to the administrator.

### Admin Module
- Dedicated administrator dashboard.
- Manage student accounts.
- Add, view, edit, and delete student records.
- Upload and manage PDF study materials.
- Organize academic resources by department and category.
- Manage educational course resources.
- View and manage student feedback.
- Monitor available learning resources.

## Technology Stack

| Technology | Purpose |
|---|---|
| PHP | Backend development |
| MySQL | Database management |
| HTML5 | Webpage structure |
| CSS3 | Styling and responsive layout |
| JavaScript | Client-side functionality |
| Bootstrap | User interface components |
| YouTube Embed | Online educational video integration |
| XAMPP | Local development environment |

## Project Structure

```text
eBuddy/
│
├── admin/                 # Admin-related pages and functionality
├── student/               # Student-related pages and functionality
├── css/                   # Stylesheets
├── js/                    # JavaScript files
├── images/                # Image assets
├── uploads/               # Uploaded study materials
├── database/              # Database files (if included)
├── index.php              # Main entry point
├── login.php              # Login functionality
├── register.php           # Student registration
└── README.md              # Project documentation
```

*Note: The structure above is a representative overview. Actual directory and filenames may differ.*

## Installation and Setup

Follow these steps to run the project locally.

### 1. Install Required Software

Install the following:

- [XAMPP](https://www.apachefriends.org/)
- Web browser (Chrome, Firefox, Edge, etc.)

### 2. Clone the Repository

```bash
git clone https://github.com/your-username/ebuddy.git
```

### 3. Move the Project

Copy the project folder into the XAMPP `htdocs` directory.

Example:

```text
C:\xampp\htdocs\eBuddy
```

### 4. Start XAMPP Services

Open the XAMPP Control Panel and start:

- Apache
- MySQL

### 5. Create the Database

1. Open phpMyAdmin in your browser.
2. Create a new MySQL database.
3. Import the project's provided SQL database file, if included.
4. Update the database connection settings in the project's PHP configuration file.

### 6. Configure Database Connection

Update the database credentials according to your local MySQL configuration.

Example:

```php
$host = "localhost";
$user = "root";
$password = "";
$database = "your_database_name";

$conn = mysqli_connect($host, $user, $password, $database);
```

### 7. Run the Project

Open your browser and visit:

```text
http://localhost/eBuddy/
```

The application should now be accessible locally.

## User Roles

| Role | Responsibilities |
|---|---|
| Student | Access study materials, explore courses, manage profile, and submit feedback |
| Administrator | Manage students, academic resources, courses, and feedback |

## Project Objectives

- Provide a centralized platform for college academic resources.
- Make study materials easily accessible to students.
- Reduce dependency on physical copies of learning materials.
- Support digital learning through online educational courses.
- Simplify the management of student records and academic resources.
- Improve communication between students and administrators through feedback.

## Future Enhancements

- Password reset through email verification.
- Advanced search and filtering functionality.
- Improved role-based access control.
- Enhanced file upload validation and security.
- Student notifications for newly uploaded materials.
- Improved mobile responsiveness.
- Online assignment and submission management.
- Student activity tracking and reporting.

## Security Considerations

- Use secure password hashing.
- Validate and sanitize user inputs.
- Implement CSRF protection for state-changing requests.
- Restrict access to administrator functionality.
- Validate uploaded file types and sizes.
- Protect database credentials and configuration files.
- Use prepared statements for database queries.

## Contributing

Contributions, suggestions, and improvements are welcome.

1. Fork this repository.
2. Create a new branch.
3. Make your changes.
4. Commit your changes.
5. Submit a pull request.

## License

This project is available for educational and learning purposes. Add an appropriate open-source license if you intend to permit redistribution and reuse.

## Author

**Project:** eBuddy – College E-Library Management System

Developed as a web-based academic resource management platform.
