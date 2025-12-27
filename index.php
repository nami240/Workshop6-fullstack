<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Student List</h2>
<a href="add_student.php">Add New Student</a>
<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
    <th>Actions</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM students");
while($row = $result->fetch_assoc()){
    echo "<tr>";
    echo "<td>".$row['id']."</td>";
    echo "<td>".$row['name']."</td>";
    echo "<td>".$row['email']."</td>";
    echo "<td>".$row['course']."</td>";
    echo "<td>
            <a href='edit_student.php?id=".$row['id']."'>Edit</a> |
            <a href='delete_student.php?id=".$row['id']."' onclick='return confirm(\"Delete this student?\")'>Delete</a>
          </td>";
    echo "</tr>";
}
?>
</table>

</body>
</html>
