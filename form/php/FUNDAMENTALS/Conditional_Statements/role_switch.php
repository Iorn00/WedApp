<?php
// Charlie (U003)
$role = "student";
switch ($role) {
 case "admin": echo "Admin"; break;
 case "teacher": echo "Teacher"; break;
 case "student": echo "Student"; break;
 default: echo "Unknown role";
}