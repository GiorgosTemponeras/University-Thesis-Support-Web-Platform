<?php

$dbserver="localhost";
$dbuser="root";
$dbpass="";
$dbname="projectweb";

$conn =new mysqli($dbserver,$dbuser,$dbpass,$dbname);

if ($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}

?>