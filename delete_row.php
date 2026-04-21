<?php
include("connection.php");
$sql = "DELETE FROM student_info WHERE ID = 567";
if($conn->query($sql)===true)
    echo " The row delete successfully!"
?>