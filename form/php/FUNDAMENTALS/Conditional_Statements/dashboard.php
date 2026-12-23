<?php
// Bob (U002)
$role = "teacher";
if ($role === "admin") {
 echo "Admin dashboard";
} elseif ($role === "teacher") {
 echo "Teacher dashboard";
} else {
 echo "Student dashboard";
}