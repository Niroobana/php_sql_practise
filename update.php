<?php
include "db.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $res = mysqli_query($conn, "SELECT * FROM studentsystem WHERE id = $id");
    $student = mysqli_fetch_assoc($res);
}

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $email = $_POST['email'];

    $sql = "UPDATE studentsystem SET name='$name', age='$age', email='$email' WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        header("Location: list.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<form method="post">
    Name: <input type="text" name="name" value="<?= $student['name'] ?>" required><br>
    Age: <input type="number" name="age" value="<?= $student['age'] ?>" required><br>
    Email: <input type="email" name="email" value="<?= $student['email'] ?>" required><br>
    <button type="submit" name="update">Update</button>
</form>



<!-- $sql="SELECT studentsystem.name,course.course_name FROM studentsystem INNER JOIN course ON studentsystem.course_id=course.id";  -->