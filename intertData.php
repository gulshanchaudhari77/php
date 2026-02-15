<?php

echo "We are connecting with DB <br>";

$servername = "localhost";
$username = "root";
$password = "12345";
$database = "update2";

// create connection
$conn = mysqli_connect($servername, $username, $password, $database);

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

echo "Server connected successfully <br>";

//using variabel
$name="anmol";
$email="anmol@gmail.com";
$contact="234432234";

// SQL query
$sql = "INSERT INTO `users` ( `name`, `email`, `contact`) 
        VALUES ( '$name', '$email', '$contact')";

// execute query
$result = mysqli_query($conn, $sql);

if($result){
    echo "Data inserted successfully";
}else{
    echo "Error: " . mysqli_error($conn);
}

?>
