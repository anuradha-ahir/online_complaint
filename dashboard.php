
<?php
session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Welcome to Complaint Management System!</h2>

<a href="complaint.php">Submit Complaint</a>
<br><br>

<a href="track.php">Track Complaint</a>
<br><br>

<a href="logout.php">Logout</a>

</body>
</html>
