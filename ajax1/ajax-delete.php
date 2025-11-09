<?php 
$id=$_POST["id"];
$con=mysqli_connect("localhost","root","","ajax1");
$sql="DELETE FROM students WHERE id={$id}";


if (mysqli_query($con,$sql)) {
    echo 1;
} else {
    echo 0;
}








?>