<?php
session_start();

if(!isset($_SESSION['admin'])){
header("Location: admin_login.php");
exit();
}


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dental_clinic";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM appointments ORDER BY appointment_date";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Dashboard</title>

<style>

body{
font-family:Arial;
padding:40px;
background:#f4f4f4;
}

table{
width:100%;
border-collapse:collapse;
background:white;
}

th,td{
padding:12px;
border:1px solid #ddd;
text-align:center;
}

th{
background:#0077b6;
color:white;
}

h1{
margin-bottom:20px;
}

</style>

</head>

<body>

<h1>Smile For Miles — Appointment Records</h1>
<a href="logout.php">
<button style="margin-bottom:20px;background:#e63946;color:white;border:none;padding:10px 15px;cursor:pointer;">
Logout
</button>
</a>

<table>

<tr>

<th>ID</th>
<th>Name</th>
<th>Phone</th>
<th>Email</th>
<th>Treatment</th>
<th>Appointment Date</th>
<th>Reminder</th>
<th>Created</th>
<th>Edit</th>
<th>Delete</th>

</tr>

<?php

if ($result->num_rows > 0) {

while($row = $result->fetch_assoc()) {

echo "<td><a href='edit_appointment.php?id=".$row["id"]."'>Edit</a></td>";

echo "<td><a href='send_reminder.php?email=".$row["email"]."'>Send Reminder</a></td>";

echo "<td><a href='delete_appointment.php?id=".$row["id"]."'>Delete</a></td>";
echo "<tr>";

echo "<td>".$row["id"]."</td>";
echo "<td>".$row["name"]."</td>";
echo "<td>".$row["phone"]."</td>";
echo "<td>".$row["email"]."</td>";
echo "<td>".$row["treatment"]."</td>";
echo "<td>".$row["appointment_date"]."</td>";
echo "<td>".$row["created_at"]."</td>";

echo "</tr>";

}

}

?>

</table>

</body>

</html>