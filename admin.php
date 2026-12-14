
<?php
include "db.php";

// Update Complaint Status
if(isset($_POST['update']))
{
    $id = (int)$_POST['id'];
    $status = $_POST['status'];

    $sql = "UPDATE complaints SET status='$status' WHERE id=$id";

    if(mysqli_query($conn,$sql))
    {
        echo "Status Updated Successfully!";
    }
}

// Display Complaints
$result = mysqli_query($conn,"SELECT * FROM complaints");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>

<h2>Admin Dashboard</h2>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>User ID</th>
    <th>Category</th>
    <th>Description</th>
    <th>Status</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result))
{
?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['user_id']; ?></td>
    <td><?php echo htmlspecialchars($row['category']); ?></td>
    <td><?php echo htmlspecialchars($row['description']); ?></td>
    <td><?php echo htmlspecialchars($row['status']); ?></td>
</tr>

<?php
}
?>

</table>

<h3>Update Complaint Status</h3>

<form method="POST">

Complaint ID:
<input type="number" name="id" required>

<select name="status">
    <option>Pending</option>
    <option>In Progress</option>
    <option>Resolved</option>
</select>

<button type="submit" name="update">Update</button>

</form>

</body>
</html>

