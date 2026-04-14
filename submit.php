<?php
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type = $_POST['leave_type'];
    $start = $_POST['start_date'];
    $end = $_POST['end_date'];
    $reason = $_POST['reason'];

    // Default user_id 1 maan rahe hain jo database mein insert kiya tha
    $sql = "INSERT INTO LeaveRequests (user_id, leave_type, start_date, end_date, reason, status) 
            VALUES (1, '$type', '$start', '$end', '$reason', 'Pending')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Leave Applied Successfully!'); window.location.href='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>