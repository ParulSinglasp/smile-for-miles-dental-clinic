<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dental_clinic";

$conn = new mysqli($servername, $username, $password, $dbname);

$id = $_POST['id'];
$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$treatment = $_POST['treatment'];
$date = $_POST['appointment_date'];

$sql = "UPDATE appointments 
SET name='$name',
phone='$phone',
email='$email',
treatment='$treatment',
appointment_date='$date'
WHERE id=$id";

$conn->query($sql);

header("Location: view_appointments.php");

$conn->close();

?>