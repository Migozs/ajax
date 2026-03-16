<?php
include "connect.php";

$id = $_POST['id'];
$sql = "delete from students where id='$id'";

if($conn->query($sql)){
    echo "Deleted Successfully";
}else{
    echo "error";
}
?>