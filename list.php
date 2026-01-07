<?php
include "db.php";
$result = mysqli_query($conn, "SELECT * FROM studentsystem");
?>

<table border="1">
<tr><th>ID</th><th>Name</th><th>Age</th><th>Email</th></tr>
<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
  <td><?= $row['id'] ?></td>
  <td><?= $row['name'] ?></td>
  <td><?= $row['age'] ?></td>
  <td><?= $row['email'] ?></td>
  <!-- <td>
    <a href="update.php?id=<?= $row['id'] ?>">Edit</a> |
    <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this student?')">Delete</a>
  </td> -->
</tr>

<?php } ?>
</table>

<!-- FROM WHERE|AND/OR|PATTERN|ORDER BY -->
 <!-- LIMIT  5-->
  <!-- DISTINCT -->
   <!-- COUNT() | SUM() | AVG() | MAX() | MIN() -->
    <!--  GROUP BY age -->
      <!-- BETWEEN  -->