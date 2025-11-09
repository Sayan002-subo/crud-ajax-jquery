<?php 

$id = $_POST["id"];
$con=mysqli_connect("localhost","root","","ajax1");
$sql="SELECT * FROM students WHERE id={$id}";
$output = "";
if ($result=mysqli_query($con,$sql)) {
    $output .= "
        <table>
            <tr>
                <th>Id</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Submit</th>
            </tr>
            
        
    "; 

    while ($row = mysqli_fetch_assoc($result)) {
        $output .= "
            <tr>
                    <td>{$row["id"]}</td>
                    <td><input type='text' id='edit-fname' value={$row["first_name"]}></td>
                    <td><input type='text' id='edit-lname'  value={$row["last_name"]}></td>
                    <td><button class='save-btn' data-id={$row["id"]} >Save</button></td>
                   
                    
                </tr>
        ";
        $output .= "</table>";
    }

    echo $output;
    mysqli_close($con);
} 









?>