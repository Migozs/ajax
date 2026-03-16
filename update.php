<?php
include "connect.php";

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$course = $_POST['course'];
$year = $_POST['year'];

$sql = "update students set name='$name', email='$email', course='$course', year_level='$year' where id='$id'";

if($conn->query($sql)){
    echo "Data Updated Successfully";
} else {
    echo "error";
}
?>