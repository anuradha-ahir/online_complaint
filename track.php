
<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Track Complaint</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Track Your Complaint</h2>

<form method="POST">

    Enter Complaint ID:
    <input type="number" name="id" required>

    <button type="submit" name="track">Track</button>

</form>

<?php

if(isset($_POST['track']))
{
    $id = (int)$_POST['id'];
    $user = $_SESSION['user_id'];

    $sql = "SELECT * FROM complaints
            WHERE id=$id AND user_id=$user";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0)
    {
        $row = mysqli_fetch_assoc($result);

        echo "<h3>Complaint ID: " . $row['id'] . "</h3>";
        echo "Category: " . htmlspecialchars($row['category']);
        echo "<br>Status: " . htmlspecialchars($row['status']);
    }
    else
    {
        echo "Complaint Not Found";
    }
}

?>

</body>
</html>
