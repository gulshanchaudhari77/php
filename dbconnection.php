<?php
echo "we are connection with db <br>";

$servername = "localhost";
$username = "root";
$password = "12345";

// create connection
$conn = mysqli_connect($servername, $username, $password);

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

echo "Server connected successfully yzhhh <br>";

// db create 
$sql = "CREATE DATABASE form";
$result = mysqli_query($conn, $sql);

if($result){
    echo "The DB was created successfully";
}else{
    echo "Error DB creation failed: " . mysqli_error($conn);
}

?>
