<?php
session_start();
if(isset($_POST['eser']) && isset($_POST['pass']))//check if user has accessed the pg using form
if(isset($_SESSION['user']))//avoid executing the code multiple times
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
