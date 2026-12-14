
<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

if(isset($_POST['submit']))
{
    $user = $_SESSION['user_id'];
    $category = $_POST['category'];
    $description = $_POST['description'];

    $sql = "INSERT INTO complaints(user_id,category,description)
            VALUES('$user','$category','$description')";

    if(mysqli_query($conn,$sql))
    {
        $id = mysqli_insert_id($conn);
        echo "Complaint Submitted Successfully!";
        echo "<br>Complaint ID: " . $id;
    }
}
?>
<link rel="stylesheet" href="style.css">

<h2>Submit Complaint</h2>

<form method="POST">

Category:
<select name="category">
    <option>Electricity</option>
    <option>Water</option>
    <option>Road</option>
    <option>Other</option>
</select>

<br><br>

Description:
<textarea name="description" required></textarea>

<br><br>

<button type="submit" name="submit">
Submit Complaint
</button>

</form>
