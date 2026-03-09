<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dental_clinic";

$conn = new mysqli($servername, $username, $password, $dbname);

$sql = "SELECT name, appointment_date FROM appointments";

$result = $conn->query($sql);

$events = [];

while($row = $result->fetch_assoc()){

$events[] = [
"title" => $row["name"],
"start" => $row["appointment_date"]
];

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Appointment Calendar</title>

<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

<style>

body{
font-family:Arial;
padding:40px;
}

#calendar{
max-width:900px;
margin:auto;
}

</style>

</head>

<body>

<h1>Smile For Miles Appointment Calendar</h1>

<div id="calendar"></div>

<script>

document.addEventListener('DOMContentLoaded', function() {

var calendarEl = document.getElementById('calendar');

var calendar = new FullCalendar.Calendar(calendarEl, {

initialView: 'dayGridMonth',

events: <?php echo json_encode($events); ?>

});

calendar.render();

});

</script>

</body>

</html>