<?php
include "db.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM studentsystem WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        header("Location: list.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
