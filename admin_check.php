<?php

$name=$_POST['uname'];
$password=$_POST['password'];

$conn=mysqli_connect('localhost','root','','hotel_data');
if ($conn->connect_error) {
   die("Connection failed: " . $conn->connect_error);
}


$sql="select * from admin where name='$name' & password='$password'";

$result=mysqli_query($conn,$sql);
$check =mysqli_fetch_assoc($result);

if($check)
{
    header('Location:http://localhost/project/dashbord.php');
}
else
{
    echo("<script>alert('username or password is incorrect ');</script>");
    header('Location:http://localhost/project/login.php');
}
?>