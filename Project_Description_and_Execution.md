# College Management System

## Project Description

The College Management System is a web-based application developed using PHP, HTML, and MySQL. It is designed to manage and streamline the administrative, academic, and student-related activities of a college. The system provides different dashboards and functionalities for three main user roles: Admin, Teacher, and Student.

### Key Features
- **User Authentication:** Secure login for Admin, Teacher, and Student roles.
- **Role-Based Dashboards:** Each user type has a dedicated dashboard with relevant features.
- **Student Management:** Admins can manage student records, attendance, and results.
- **Teacher Management:** Admins can manage teacher profiles and assign roles.
- **Attendance Tracking:** Teachers can update and view student attendance.
- **Internal Marks:** Teachers can enter and update internal marks for students.
- **Event Management:** Admins can add and manage college events.

## Project Execution (How to Run)

1. **Requirements:**
   - XAMPP/WAMP server (for Apache, PHP, and MySQL)
   - Web browser

2. **Setup Steps:**
   1. Place the project folder (`CollegeManagementSystem-master`) in the `htdocs` directory of XAMPP.
   2. Start Apache and MySQL from the XAMPP control panel.
   3. Open phpMyAdmin and create a new database named `db`.
   4. Import the `db.sql` file provided in the project to set up the required tables and sample data.
   5. Open a web browser and go to `http://localhost/CollegeManagementSystem-master/index.php`.

3. **Login Credentials (Sample):**
   - **Admin:** Username: `admin` | Password: `admin`
   - **Teacher:** Username: `tchr1` | Password: `tchr1`
   - **Student:** Username: `stu1` | Password: `stu1`

4. **Usage:**
   - After login, users are redirected to their respective dashboards (Admin, Teacher, Student).
   - Admins can manage users, events, and view reports.
   - Teachers can manage attendance and marks.
   - Students can view their attendance, marks, and events.

## Database Structure (Summary)
- **profile:** Stores user credentials and roles.
- **teacher, student, hod, advisor:** Store respective user details.
- **inta, intb, intf:** Store internal marks for students.
- **event:** Stores college events.
- **atten:** Stores student attendance.

---

This system is ideal for demonstrating basic college management functionalities and can be extended further as per requirements.
## Detailed Module Explanations

### 1. Admin Module
**Purpose:** The Admin module is the core management interface for the system. Admins have the highest privileges and can manage all other modules.

**Features:**
- **Teacher Management:** Add, view, and remove teacher records. Admins can input teacher details such as username, name, department, qualification, position, and joining date.
- **Student Management:** Add, view, and remove student records. Admins can input student details including username, name, department, semester, and address.
- **Event Management:** Add, view, and remove college events. Admins can specify event name, date, and ID.
- **User Login Management:** Create user logins for Admin, Teacher, and Student roles by assigning usernames, passwords, and roles.
- **View Details:** View all teachers, students, and events in tabular format, with options to remove records.
- **Logout:** Securely log out of the admin dashboard.

### 2. Teacher Module
**Purpose:** The Teacher module allows teachers to manage academic records and view their own profiles.

**Features:**
- **Profile:** View personal details such as ID, name, department, joining date, and qualification.
- **Mark Management:** Enter and update internal marks for students (1st and 2nd internals) and update student attendance.
- **Search Student:** Search for students by ID or name to view their details.
- **Logout:** Securely log out of the teacher dashboard.

### 3. Student Module
**Purpose:** The Student module provides students with access to their academic records and advisor information.

**Features:**
- **Profile:** View personal details such as ID, name, department, semester, address, and attendance.
- **Marks:** View internal marks for all subjects, including 1st, 2nd, and final internal marks with percentages.
- **Advisor:** View assigned advisor details, including advisor's name, department, and contact number.
- **Events:** View a list of upcoming and past college events.
- **Logout:** Securely log out of the student dashboard.

### 4. Event Module
**Purpose:** The Event module manages college events.

**Features:**
- **Admin:** Can add new events (name, date, ID), view all events, and remove events.
- **Student:** Can view all events in their dashboard.

### 5. Advisor Module
**Purpose:** The Advisor module links students to their academic advisors.

**Features:**
- **Student:** Can view their assigned advisor's details (name, department, phone number) based on their semester and department.
- **Admin:** Can manage advisor assignments via the database.

### 6. User Login Module
**Purpose:** Handles authentication and user role assignment.

**Features:**
- **Admin:** Can create new user logins for all roles.
- **All Users:** Secure login and session management for accessing respective dashboards.

---
