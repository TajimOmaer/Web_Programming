<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Registration Form</h2>
    <form action="insert.php" method="post">
        ID:     <input type="number" name="id"> <br><br>
        Username: <input type="text" name="user"> <br><br>
        Password: <input type="password" name="pass"> <br><br>
        <input type="submit" value="Delete">
    </form>
</body>
</html>

<?php
include("connection.php");
if(isset($_POST['submit'])){
    $password=$_POST['pass'];

    $sql = "SELECT * FROM student_info WHERE  Password ='$password'";

    $result = mySqli_query($conn, $sql);
    $count = mysqli_num_rows($result);

    if($count == 1){
        $sql = "UPDATE student_info SET new_pass WHERE  Password ='$password'";
    }
    else{
        echo '<script>alert("Invalid username or password")</script>';
    }
}

?>