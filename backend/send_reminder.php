<?php

$to = $_GET['email'];

$subject = "Dental Appointment Reminder - Smile For Miles";

$message = "Dear Patient,

This is a reminder for your dental appointment at Smile For Miles Clinic.

Please visit the clinic on your scheduled appointment date.

Thank you,
Dr. Parul Singla
Smile For Miles Dental Clinic";

$headers = "From: smileformilesclinic@gmail.com";

mail($to,$subject,$message,$headers);

echo "Reminder Email Sent Successfully";

?>