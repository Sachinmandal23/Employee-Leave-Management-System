# Employee Leave Management System 🏢

A web-based application designed to automate the process of requesting and approving leaves for a small company (up to 50 employees). This project was developed as part of the HyScaler technical assignment.

## 🚀 Features
- **User Authentication:** Secure login for Employees and Managers with role-based access.
- **Leave Submission:** Simple form for employees to apply for 'Vacation' or 'Sick Leave' with date validation.
- **Manager Dashboard:** Real-time interface for managers to Approve or Reject pending requests.
- **Automatic Balance Tracking:** Deducts leave days from the user's balance (15 Vacation, 10 Sick days) only upon approval.
- **Leave Calendar:** A centralized view for managers to see the team's leave schedule.

## 🛠️ Tech Stack
- **Frontend:** HTML5, CSS3
- **Scripting:** JavaScript (Form validation & UI logic)
- **Backend:** PHP (Server-side processing)
- **Database:** MySQL (Relational data storage)

## 📁 Project Structure
- `index.php` - Main Landing/Login page.
- `employee_dashboard.php` - Employee interface for leave requests.
- `manager_dashboard.php` - Manager interface for approvals and calendar.
- `db.php` - Database connection configuration.
- `hyscaler_leave_db.sql` - Database schema and sample data backup.
- `Sachin_Mandal_Assignment.pdf` - Detailed technical report.

## ⚙️ How to Setup
1. Clone the repository to your local server (XAMPP/WAMP `htdocs` folder).
2. Import the `hyscaler_leave_db.sql` file into your PHPMyAdmin.
3. Update `db.php` with your local database credentials.
4. Access the project via `localhost/Employee-Leave-Management-System`.

---
**Developed by:** Sachin Kumar Mandal  
**Submission Date:** 18th March 2026
