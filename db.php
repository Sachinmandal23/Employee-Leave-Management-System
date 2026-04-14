<?php
$conn = mysqli_connect("localhost", "root", "", "hyscaler_leave_db");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>