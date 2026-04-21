//inser.php

<?php
include("connection.php");

// error_reporting(E_ALL);
// ini_set('display_errors',1);

$sql = "INSERT INTO student_info(ID, Username, Password)
        VALUES('$_POST[id]', '$_POST[user]','$_POST[pass]')";
        
if($conn -> query($sql)===true){
    echo "New Record is inserted successfully";
}
?>