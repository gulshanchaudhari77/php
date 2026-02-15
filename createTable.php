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

// create table 
$sql = "CREATE TABLE users (
    sno INT NOT NULL AUTO_INCREMENT,
    name VARCHARquery(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    contact VARCHAR(15) NOT NULL,
    PRIMARY KEY (sno)
) ENGINE=InnoDB;";

// execute query
$result = mysqli_query($conn, $sql);

if($result){
    echo "Table created successfully";
}else{
    echo "Error creating table: " . mysqli_error($conn);
}

?>
