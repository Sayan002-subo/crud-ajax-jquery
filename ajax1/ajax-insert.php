<?php  

$fname=$_POST['first_name'];
$lname=$_POST['last_name'];

$con=mysqli_connect('localhost','root','','ajax1');
$sql="INSERT INTO students(first_name,last_name) VALUES ('{$fname}','{$lname}')";

if (mysqli_query($con,$sql)) {
    echo 1;
} else {
    echo 0;
}


?>