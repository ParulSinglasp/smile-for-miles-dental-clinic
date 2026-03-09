<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dental_clinic";

$conn = new mysqli($servername, $username, $password, $dbname);

$id = $_GET['id'];

$sql = "SELECT * FROM appointments WHERE id=$id";

$result = $conn->query($sql);

$row = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Appointment</title>

<style>

body{
font-family:Arial;
padding:40px;
}

input,select{
width:300px;
padding:10px;
margin:10px 0;
}

button{
padding:10px;
background:#0077b6;
color:white;
border:none;
}

</style>

</head>

<body>

<h2>Edit Appointment</h2>

<form action="update_appointment.php" method="POST">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<input type="text" name="name" value="<?php echo $row['name']; ?>">

<input type="tel" name="phone" value="<?php echo $row['phone']; ?>">

<input type="email" name="email" value="<?php echo $row['email']; ?>">

<select name="treatment">

<option>Dental Implant</option>
<option>Crown</option>
<option>Plaque Cleaning</option>
<option>Root Canal</option>

</select>

<input type="date" name="appointment_date" value="<?php echo $row['appointment_date']; ?>">

<br>

<button type="submit">Update Appointment</button>

</form>

</body>

</html>