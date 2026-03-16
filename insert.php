<?php
include "connect.php";

$name = $_POST['name'];
$email = $_POST['email'];
$course = $_POST['course'];
$year = $_POST['year'];

$sql = "insert into students(name,email,course,year_level) values('$name','$email','$course','$year')";

if($conn->query($sql)){
    echo "Data added Successfully";
}else{
    echo "error";
}
?>