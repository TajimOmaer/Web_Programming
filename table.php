<?php
include("connection.php");

$sql = "CREATE Table student_info (
    ID int(10),
    Username varchar(20),
    Password varchar(15)
)";

if($conn -> query($sql)===true){
    echo " Table Created Successfully";
}
?>