<?php
require("dbcon.php");
$user = $_POST['user'];
$pass = $_POST['pass'];
$sql= "SELECT * FROM user WHERE username = '$user' AND password= '$pass' ";
echo $sql;
$result = $conn->query($sql);
if($result->num_rows ==1) {
include("profile.php");
}
else{
echo "invalid user";
include("loginform.php");
}
$conn->close();
