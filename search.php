<?php
include "connect.php";

$keyword = $_POST['keyword'];
$sql = "select * from students where name like '%$keyword%' or email like '%$keyword%'";
$result = $conn->query($sql);

echo "<table border=1>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Course</th>
<th>Year</th>
<th>Action</th>
</tr>";

while($row = $result->fetch_assoc()){
    echo "<tr>
    <td>".$row['id']."</td>
    <td>".$row['name']."</td>
    <td>".$row['email']."</td>
    <td>".$row['course']."</td>
    <td>".$row['year_level']."</td>
    <td>
    <button onclick='deleteData(".$row['id'].")'>Delete</button>
    <button onclick=\"editData('".$row['id']."','".$row['name']."','".$row['email']."','".$row['course']."','".$row['year_level']."')\">Edit</button>
    </td></tr>";
}
echo "</table>";
?>