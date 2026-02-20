# TaskFlow - PHP/MySQL CRUD Application

## 📋 Project Overview

TaskFlow is a **Task & Workload Management System** that has been converted from a JavaScript-based application to a **PHP + MySQL** CRUD (Create, Read, Update, Delete) application. It provides comprehensive task management with priority recommendations, deadline reminders, and status reports.

---

## 🎯 Features

✅ **CRUD Operations**
- **CREATE**: Add new tasks with detailed information
- **READ**: View all tasks in a structured table
- **UPDATE**: Edit task details and status
- **DELETE**: Remove completed or unwanted tasks

✅ **Task Management**
- Add tasks with priority levels (High, Medium, Low)
- Categorize tasks (Personal, Office)
- Set start dates, deadlines, and estimated time
- Track task status (Not Started, In Progress, Completed)

✅ **Smart Recommendations**
- Get priority-based task recommendations
- Filter incomplete tasks by urgency
- View pending tasks at a glance

✅ **Deadline Reminders**
- See today's tasks
- Get alerts for tomorrow's tasks
- View comprehensive task timeline

✅ **Reports & Analytics**
- Task status distribution charts
- Priority distribution visualization
- Task completion statistics
- Upcoming deadlines overview

---

## 🗄️ Database Schema

```sql
CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    taskname VARCHAR(150) NOT NULL,
    taskdesc TEXT,
    category VARCHAR(50) NOT NULL,
    priority VARCHAR(20) NOT NULL,
    sdate DATE,
    ddate DATE,
    etime TIME,
    status VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)
```

---

## 📁 File Structure

```
JavaScript_Project/
├── config.php                 # Database connection configuration
├── create_db.php             # Database & table creation script
├── index.php                 # Main CRUD dashboard (Create, Read, Delete)
├── edit.php                  # Update task details
├── reports.php               # Task status reports & analytics
├── recommendations.php       # Priority-based recommendations
├── reminders.php            # Deadline alerts & reminders
└── [old HTML files]         # Legacy JavaScript files (can be archived)
```

---

## 🚀 Setup Instructions

### Prerequisites
- PHP 7.4 or higher
- MySQL/MariaDB server
- Local server (XAMPP, WAMP, LAMP, or similar)
- Web browser

### Step 1: Install Local Server
- Download and install **XAMPP** (or WAMP/LAMP)
- Start Apache and MySQL services

### Step 2: Create Database
1. Navigate to project directory in your browser:
   ```
   http://localhost/Javascript_Project/create_db.php
   ```
2. This will automatically create the database and table

### Step 3: Configure Database Connection
Edit `config.php` if needed:
```php
$host = "localhost";
$username = "root";
$password = "";
$database = "taskflow_db";
```

### Step 4: Access the Application
Open in your browser:
```
http://localhost/Javascript_Project/index.php
```

---

## 📖 Module Details

### 1. **Main Dashboard (index.php)**
- ✨ Add new tasks
- 📊 View all tasks in table format
- ✏️ Edit task details
- 🗑️ Delete tasks
- 📈 Real-time statistics

### 2. **Edit Task (edit.php)**
- Modify task information
- Update task status
- Change priority and deadlines
- Direct link from main dashboard

### 3. **Task Reports (reports.php)**
- 📊 Status distribution pie chart
- 🎯 Priority distribution pie chart
- 📅 Upcoming deadlines list
- 📈 Completion statistics

### 4. **Recommendations (recommendations.php)**
- 🚀 Get recommended task to work on
- 🎯 Based on priority and deadline
- 📋 View all pending tasks

### 5. **Reminders (reminders.php)**
- 🔔 Today's tasks
- 📅 Tomorrow's tasks
- ⏰ All pending tasks overview
- Priority-based color coding

---

## 🔄 CRUD Operations Guide

### CREATE (Add Task)
```
1. Go to Main Dashboard (index.php)
2. Fill the form with task details
3. Click "Submit" button
4. Task appears in the table
```

### READ (View Tasks)
```
1. Main dashboard displays all tasks
2. Table shows: ID, Name, Task, Description, Category, Priority, Deadline, Status
3. Sort by clicking table headers (with custom sorting)
4. View reports for analytics
```

### UPDATE (Edit Task)
```
1. Click "Edit" button on any task row
2. Modify the fields
3. Click "Update Task" button
4. Returns to main dashboard with changes saved
```

### DELETE (Remove Task)
```
1. Click "Delete" button on any task row
2. Confirm deletion
3. Task is removed from database
```

---

## 🎨 UI Features

- **Bootstrap 5** - Responsive design
- **Font Awesome Icons** - Professional icons
- **Chart.js** - Data visualization
- **Color-coded Badges** - Priority and status indicators
- **Mobile Responsive** - Works on all devices

---

## 🔒 Security Notes

> ⚠️ **Important**: The current implementation uses basic string concatenation for database queries. For production use, implement:

```php
// Use Prepared Statements (recommended)
$stmt = $conn->prepare("INSERT INTO tasks (name, taskname) VALUES (?, ?)");
$stmt->bind_param("ss", $name, $taskname);
$stmt->execute();
```

---

## 📊 Sample Data

To test the application, add tasks like:

| Name | Task | Priority | Category | Deadline |
|------|------|----------|----------|----------|
| John | Website Redesign | High | Office | 2025-02-25 |
| Sarah | Bug Fixing | Medium | Office | 2025-02-23 |
| Mike | Grocery Shopping | Low | Personal | 2025-02-21 |

---

## 🐛 Troubleshooting

### Issue: "Connection failed"
- ✅ Check if MySQL is running
- ✅ Verify database credentials in `config.php`
- ✅ Check if database exists

### Issue: "Table doesn't exist"
- ✅ Run `create_db.php` to create tables

### Issue: "Form not submitting"
- ✅ Check radio buttons are selected
- ✅ Verify all required fields are filled
- ✅ Check browser console for errors

---

## 🚀 Future Enhancements

- User authentication system
- Multi-user support
- Task assignment to team members
- Email notifications
- Mobile app integration
- Task recurring/subtasks
- Advanced filtering & search
- Data export (PDF/Excel)

---

## 📝 License & Credits

**Developer**: Jayasri
**Last Updated**: February 2025
**Version**: 2.0 (PHP/MySQL CRUD)

---

## 📞 Support

For issues or questions, check:
- Verify PHP & MySQL are running
- Check file permissions
- Review browser developer console for errors
- Ensure database connection settings are correct

---

**Happy Task Management! 🎯✨**
