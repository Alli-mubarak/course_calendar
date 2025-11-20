<?php

//connecting to mysql server using xampp

$username = "root";
$conn = new mysqli("localhost", $username,"", "course_calendar");
$conn->set_charset("utf8mb4");

