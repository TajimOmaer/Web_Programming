<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login page</title>
    <link rel="stylesheet" href="lp_without_dp.css" type="text/css">
</head>
<body>
    <h2>Login Page</h2>
    <form action="" method="post">
        Username: <input type="text" name="user"> <br><br>
        Password: <input type="password" name="pass"> <br><br>
        <input type="submit" name="submit" value="login"> <br>
    </form>
</body>
</html>
<?php
include ("connection.php");
if(isset($_POST['submit'])){
    $username= $_POST['user'];
    $password=$_POST['pass'];

    $valid_user = "admin";
    $valid_pass = "123789";

if($username === $valid_user && $password === $valid_pass){
        header('Location: https://cse.green.edu.bd/');
        exit();
    } else {
        echo '<script>alert("Invalid username or password")</script>';
    }
}