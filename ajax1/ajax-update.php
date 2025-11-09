<?php

$id=$_POST["id"];
$fname=$_POST["first_name"];
$lname=$_POST["last_name"];

$con=mysqli_connect('localhost','root','','ajax1');
$sql="UPDATE students SET first_name='{$fname}',last_name='{$lname}' WHERE id={$id}";

if (mysqli_query($con,$sql)) {
    echo 1;
} else {
    echo 0;
}







?>