<?php
include('db.php');
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $role = $_POST['role'];

    $result = mysqli_query($conn, "SELECT * FROM Users WHERE email='$email' AND role='$role'");
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['user_name'] = $user['name'];
        
        if ($user['role'] == 'Manager') {
            header("Location: admin.php");
        } else {
            header("Location: index.php");
        }
    } else {
        echo "<script>alert('Galat Email ya Role!');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Leave System</title>
    <style>
        body { font-family: Arial; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,0.1); width: 350px; }
        h2 { text-align: center; color: #1a73e8; }
        input, select, button { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        button { background: #1a73e8; color: white; border: none; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>System Login</h2>
        <form method="POST">
            <input type="email" name="email" placeholder="Enter Email" required>
            <select name="role">
                <option value="Employee">Employee</option>
                <option value="Manager">Manager</option>
            </select>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>