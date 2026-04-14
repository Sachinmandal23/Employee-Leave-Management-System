<?php
include('db.php');
session_start();
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$u_id = $_SESSION['user_id'];
$user_res = mysqli_query($conn, "SELECT * FROM Users WHERE id=$u_id");
$user_data = mysqli_fetch_assoc($user_res);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Employee Leave System</title>
    <style>
        body { font-family: Arial; background: #f0f2f5; padding: 50px; }
        .container { background: white; padding: 20px; border-radius: 10px; width: 400px; margin: auto; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        h2 { color: #1a73e8; text-align: center; }
        input, select, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #1a73e8; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        button:hover { background: #1557b0; }
    </style>
</head>
<body>
    <div style="background: #e3f2fd; padding: 15px; margin: 20px auto; border-radius: 8px; width: 80%; text-align: center; border: 1px solid #1a73e8; font-family: Arial;">
    <h3 style="margin: 0; color: #1a73e8;">Welcome, <?php echo $user_data['name']; ?>!</h3>
    <p style="margin: 5px 0;">
        <strong>Vacation Balance:</strong> <?php echo $user_data['vacation_balance']; ?> days | 
        <strong>Sick Leave:</strong> <?php echo $user_data['sick_leave_balance']; ?> days
    </p>
</div>
    <div class="container">
        <h2>Apply for Leave</h2>
        <form action="submit.php" method="POST">
            <label>Leave Type:</label>
            <select name="leave_type">
                <option value="Vacation">Vacation</option>
                <option value="Sick Leave">Sick Leave</option>
            </select>
            <input type="date" name="start_date" required>
            <input type="date" name="end_date" required>
            <textarea name="reason" placeholder="Reason for leave" rows="3" required></textarea>
            <button type="submit">Submit Request</button>
        </form>
    </div>
</body>
</html>