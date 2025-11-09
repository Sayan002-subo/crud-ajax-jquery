<?php
$con = mysqli_connect("localhost","root","","ajax1");
$sql = "SELECT * FROM students";
$result = mysqli_query($con,$sql);
//$row = mysqli_fetch_array($result);
$output = "";

if (mysqli_num_rows($result)>0) {

    $output .= "
            <table>
                <tr>
                    <th>ID</th>
                    <th>First Namar</th>
                    <th>Last Name</th>
                    <th>Delete</th>
                    <th>Edit</th>

                </tr>

 
    
    ";


    while ($row = mysqli_fetch_array($result)) {
        $output .= "
                <tr>
                    <td>{$row["id"]}</td>
                    <td>{$row["first_name"]}</td>
                    <td>{$row["last_name"]}</td>
                    <td><button class='delete-btn' data-id={$row["id"]} >Delete</button></td>
                    <td><button class='edit-btn' data-id={$row["id"]} >Edit</button></td>
                    
                </tr>
        ";
    }

    $output .= "</table>";
    echo $output;
    mysqli_close($con);
} else {
    echo "Record not found...";
}


?>