<?php
    $servername = "localhost";
    $username = "root";
    $password = "";

    $conn = mysqli_connect($servername, $username, $password);
    // include("connection.php");
    $sql = "CREATE Database d_1";

    if($conn -> query($sql) === true){
        echo "Database is created successfully";
    }else{
        echo "Unsuccessful";
    }
?>