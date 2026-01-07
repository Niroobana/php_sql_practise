<?php
$host = "localhost";
$user = "root";
$password = "";

// 1 Connect to MySQL server (no DB yet)
$conn = mysqli_connect($host, $user, $password);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
// echo "Connected successfully<br>";

// using PDO
// try {
//     $conn = new PDO("mysql:host=$host;dbname=school", $user, $password);
//     // set the PDO error mode to exception
//     $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//     echo "Connected successfully"; 
// }
// catch(PDOException $e)
// {
//     die("Connection failed: " . $e->getMessage());
// }


// 2️Create database if it doesn't exist
$dbname = "schoolsystem";
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if (mysqli_query($conn, $sql)) {
    //  echo "Database exists or created successfully";
} else {
    die("Error creating database: " . mysqli_error($conn));
}

// // 3️Connect to the database
$conn = mysqli_connect($host, $user, $password, $dbname);

// // 4️Create table if it doesn't exist
$table = "CREATE TABLE IF NOT EXISTS studentsystem (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    age INT,
    email VARCHAR(100) UNIQUE
)";
if (mysqli_query($conn, $table)) {
    //  echo "Table exists or created successfully";
} else {
    die("Error creating table: " . mysqli_error($conn));
}
?>
