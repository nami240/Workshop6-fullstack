<?php include 'db.php';
$student = null;

if(isset($_GET['id'])){
    $stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
    $stmt->bind_param("i", $_GET['id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
}

if(isset($_POST['update'])){
    $stmt = $conn->prepare("UPDATE students SET name=?, email=?, course=? WHERE id=?");
    $stmt->bind_param("sssi", $_POST['name'], $_POST['email'], $_POST['course'], $_POST['id']);
    $stmt->execute();
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Edit Student</h2>
<form method="post" action="">
    <input type="hidden" name="id" value="<?php echo $student['id']; ?>">
    Name: <input type="text" name="name" value="<?php echo $student['name']; ?>" required><br><br>
    Email: <input type="email" name="email" value="<?php echo $student['email']; ?>" required><br><br>
    Course: <input type="text" name="course" value="<?php echo $student['course']; ?>" required><br><br>
    <button type="submit" name="update">Update Student</button>
</form>
<a href="index.php">Back to List</a>

</body>
</html>
