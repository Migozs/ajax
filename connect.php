<?php
$conn = new mysqli("localhost","root","","kainisdb");

if($conn->connect_error) {
    die("Error: ".$conn->connect_error);
}
?>