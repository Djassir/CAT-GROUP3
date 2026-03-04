<?php

/*CREATED BY MOUSSA DJASSIR FADOUL REG 25/30699 ROLE DATABASE CONNECTION */

$host = "localhost";
$user = "root";
$password = "";
$database = "service_desk";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>