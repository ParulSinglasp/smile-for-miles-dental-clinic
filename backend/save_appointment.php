<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dental_clinic";

/* Database Connection */

$conn = new mysqli($servername, $username, $password, $dbname);

/* Connection Check */

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* Form Data */

$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$treatment = $_POST['treatment'];
$date = $_POST['appointment_date'];

/* Insert Query */

$sql = "INSERT INTO appointments (name, phone, email, treatment, appointment_date)
VALUES ('$name', '$phone', '$email', '$treatment', '$date')";

/* Execute Query */

if ($conn->query($sql) === TRUE) {

    echo "<h2>Appointment Booked Successfully!</h2>";
    echo "<a href='../index.html'>Go Back to Home</a>";

} else {

    echo "Error: " . $sql . "<br>" . $conn->error;

}

$conn->close();

?>