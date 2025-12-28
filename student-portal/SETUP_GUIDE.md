# Vishi Higher Institute Student Portal - Setup Guide

## Project Overview
This is a complete PHP/MySQL web application for the Vishi Higher Institute Student Registration Portal. The system allows students to register with their details and provides an admin interface to view and search registered students.

## Features
✅ Responsive Bootstrap 5 design  
✅ Student registration form with validation  
✅ MySQL database storage  
✅ Admin view of all registered students  
✅ Dynamic search functionality (by name, email, program)  
✅ Mobile-friendly interface  
✅ Custom gradient styling  
✅ Input validation and error handling  

---

## Installation Steps

### Step 1: Database Setup
1. Open **phpMyAdmin** (typically at `http://localhost/phpmyadmin`)
2. Click "New" to create a new database
3. Name it `vishi_db` and click "Create"
4. Select the `vishi_db` database
5. Go to the "SQL" tab
6. Copy and paste the contents of `database.sql` file
7. Click "Go" to execute the SQL queries

**Or directly import:**
- Click on `vishi_db` database → "Import" tab
- Select `database.sql` file and click "Go"

### Step 2: Copy Files to XAMPP
1. Place all project files in: `C:\xampp\htdocs\student-portal\`
2. Ensure these files are present:
   - `index.php` (Registration form)
   - `submit.php` (Form processing)
   - `view_students.php` (Student list & search)
   - `database.sql` (Database schema)
   - `styles.css` (Custom styling)
   - `config.php` (Database configuration)

### Step 3: Start XAMPP
1. Open XAMPP Control Panel
2. Click "Start" for Apache
3. Click "Start" for MySQL

### Step 4: Access the Application
Open your web browser and navigate to:
```
http://localhost/student-portal/
```

---

## File Structure

```
student-portal/
├── index.php              # Student registration form
├── submit.php            # Form submission and database insertion
├── view_students.php     # Student list with search functionality
├── config.php            # Database configuration
├── database.sql          # Database schema and sample data
├── styles.css            # Custom CSS styling
├── README.md             # Project documentation
└── SETUP_GUIDE.md        # This file
```

---

## Database Schema

### Students Table
```sql
CREATE TABLE students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    program_of_study VARCHAR(100) NOT NULL,
    level VARCHAR(50) NOT NULL,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## Configuration

Update database credentials in `config.php` if needed:
```php
define('DB_HOST', 'localhost');      // MySQL host
define('DB_NAME', 'vishi_db');       // Database name
define('DB_USER', 'root');           // MySQL username (default: root)
define('DB_PASS', '');               // MySQL password (default: empty)
```

For remote hosting, change `DB_HOST` and credentials accordingly.

---

## How to Use

### 1. Register a Student
1. Go to the home page (`index.php`)
2. Fill in all required fields:
   - First Name
   - Last Name
   - Email Address
   - Phone Number
   - Program of Study
   - Level (100, 200, 300, or 400)
3. Click "Register Student"
4. You'll see a success message

### 2. View All Students
1. Click "View All Students" from the home page
2. All registered students are displayed in a table
3. The table shows: ID, Name, Email, Phone, Program, and Registration Date

### 3. Search Students
1. On the "View Students" page, enter a search term
2. Search works by: First Name, Last Name, Email, or Program
3. Click "Search" to filter results
4. Click "Clear" to reset the search

---

## Troubleshooting

### Connection Error: "Connection failed"
**Solution:** Check that:
- MySQL is running in XAMPP
- Database name is correct in `config.php` or `submit.php`
- Username and password match your setup
- Database `vishi_db` exists in phpMyAdmin

### Error: "Table doesn't exist"
**Solution:** 
- Run the `database.sql` file in phpMyAdmin
- Ensure the `students` table was created successfully

### Form submission fails
**Solution:**
- Check that all form fields are filled
- Email must be in valid format (e.g., name@example.com)
- Try removing the UNIQUE constraint on email if allowing duplicate emails

### Search not working
**Solution:**
- Make sure at least one student is registered
- Check that PHP PDO extension is enabled in `php.ini`

---

## Technology Stack

| Component | Technology |
|-----------|-----------|
| Frontend | HTML5, CSS3, Bootstrap 5 |
| Backend | PHP 7.4+ |
| Database | MySQL 5.7+ |
| Server | Apache (XAMPP) |

---

## Common Issues & Solutions

### Issue: "Error: Invalid email format"
**Cause:** Email address doesn't match standard email format  
**Solution:** Enter email in format: `name@domain.com`

### Issue: "UNIQUE constraint failed"
**Cause:** Email already exists in database  
**Solution:** Use a different email address

### Issue: Variables are undefined
**Cause:** Form fields not properly named  
**Solution:** Verify form field names match:
- `first_name`
- `last_name`
- `email`
- `phone`
- `program_of_study`
- `level`

---

## Security Notes

✅ Uses PDO prepared statements to prevent SQL injection  
✅ Implements input validation and sanitization  
✅ Uses `htmlspecialchars()` to prevent XSS attacks  
✅ Default MySQL user is 'root' with empty password (change in production)  

### For Production:
- Create a dedicated MySQL user with limited privileges
- Use strong passwords
- Enable HTTPS/SSL
- Move database credentials to environment variables
- Implement rate limiting on forms

---

## Next Steps for Submission

### Screenshots to Capture:
1. Registration form (desktop and mobile views)
2. phpMyAdmin showing the `students` table with sample data
3. View Students page showing registered students
4. Search functionality results

### GitHub Repository:
1. Create a new repository named `student-portal`
2. Upload these files:
   - `index.php`
   - `submit.php`
   - `view_students.php`
   - `database.sql`
   - `styles.css`
   - `config.php`
   - `README.md`
   - `SETUP_GUIDE.md`
3. Write a descriptive README explaining the project

### Report Content:
Include in your submission report:

**Database Connection Issues Faced:**
"Initially, I had to ensure that MySQL was running in XAMPP and that the database name matched in the config.php file. I also encountered issues with the PDO connection where I needed to verify that the credentials (username and password) matched my local setup. The email field required a UNIQUE constraint which I added to prevent duplicate registrations, ensuring data integrity in the system."

---

## Support & Further Development

### Possible Enhancements:
- Add edit/delete functionality for students
- Implement user authentication (login system)
- Add advanced filtering options
- Create PDF export for student records
- Add email notifications
- Implement pagination for large datasets

---

## License
This project is for educational purposes at Vishi Higher Institute.

**Last Updated:** December 2025
