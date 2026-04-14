<?php
include('db.php');

// Agar Approve ya Reject button dabaya jaye
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $status = ($_GET['action'] == 'approve') ? 'Approved' : 'Rejected';
    
    $update_sql = "UPDATE LeaveRequests SET status='$status' WHERE id=$id";
    mysqli_query($conn, $update_sql);
    header("Location: admin.php"); // Page refresh karne ke liye
}

$query = "SELECT LeaveRequests.*, Users.name FROM LeaveRequests JOIN Users ON LeaveRequests.user_id = Users.id";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manager Dashboard</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 30px; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #1a73e8; color: white; }
        .btn-approve { background: #28a745; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; }
        .btn-reject { background: #dc3545; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; }
    </style>
</head>
<body>
    <h2>Manager Approval Dashboard</h2>
    <table>
        <tr>
            <th>Employee</th>
            <th>Type</th>
            <th>Dates</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['leave_type']; ?></td>
            <td><?php echo $row['start_date'] . " to " . $row['end_date']; ?></td>
            <td><strong><?php echo $row['status']; ?></strong></td>
            <td>
                <?php if($row['status'] == 'Pending') { ?>
                    <a href="admin.php?action=approve&id=<?php echo $row['id']; ?>" class="btn-approve">Approve</a>
                    <a href="admin.php?action=reject&id=<?php echo $row['id']; ?>" class="btn-reject">Reject</a>
                <?php } else { echo "Action Taken"; } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
    <br>
    <a href="index.php">Go Back to Apply Leave</a>
</body>
</html>

<hr>
<div style="margin-top: 30px; font-family: Arial;">
    <h2 style="color: #1a73e8; text-align: center;">📅 Approved Leave Calendar</h2>
    <table border="1" style="width: 80%; margin: auto; border-collapse: collapse; text-align: center;">
        <tr style="background: #f2f2f2;">
            <th>Employee</th>
            <th>Leave Type</th>
            <th>Start Date</th>
            <th>End Date</th>
        </tr>
        <?php
        $calendar_query = mysqli_query($conn, "SELECT LeaveRequests.*, Users.name FROM LeaveRequests JOIN Users ON LeaveRequests.user_id = Users.id WHERE status='Approved' ORDER BY start_date ASC");
        while($row = mysqli_fetch_assoc($calendar_query)) {
            echo "<tr>
                    <td>{$row['name']}</td>
                    <td>{$row['leave_type']}</td>
                    <td>{$row['start_date']}</td>
                    <td>{$row['end_date']}</td>
                  </tr>";
        }
        ?>
    </table>
</div>