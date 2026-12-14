
<?php
include "db.php";

header("Content-Type: application/json");

$result = mysqli_query($conn, "SELECT * FROM complaints");

$data = array();

while($row = mysqli_fetch_assoc($result))
{
    $data[] = $row;
}

echo json_encode([
    "status" => "success",
    "message" => "Complaints fetched successfully!",
    "data" => $data
]);
?>
