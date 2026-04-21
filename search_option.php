<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Page</title>
</head>
<body>

<div class="box">
    <h2>Search Student</h2>
    <form method="post">
        ID:<input type="number" name="id" placeholder="Enter Your ID"> <br><br>
        <input type="submit" name="submit" value="Search">
    </form>
</div>
</body>
</html>

<?php
include("connection.php");

if(isset($_POST['submit'])){
    $search = $_POST['id']; 

    $sql = "SELECT * FROM student_info WHERE ID = '$search'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){
        echo "<h3>Search Results:</h3>";
        while($row = mysqli_fetch_assoc($result)){
            echo "ID: ".$row['ID']."<br>";
            echo "Username: ".$row['Username']."<br>";
            echo "Password: ".$row['Password']."<br>";
        }
    } else {
        echo "No results found";
    }
}
?>