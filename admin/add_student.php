<?php
include("../includes/config.php");

if(isset($_POST['save'])){

$name=$_POST['name'];
$roll=$_POST['roll'];
$class=$_POST['class'];
$phone=$_POST['phone'];

mysqli_query($conn,

"INSERT INTO students
(name,roll_no,class_name,phone)
VALUES
('$name','$roll','$class','$phone')");

header("Location: students.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
</head>

<body>

<h2>Add Student</h2>

<form method="POST">

<input type="text" name="name" placeholder="Student Name"><br><br>

<input type="text" name="roll" placeholder="Roll Number"><br><br>

<input type="text" name="class" placeholder="Class"><br><br>

<input type="text" name="phone" placeholder="Phone"><br><br>

<button name="save">
Save Student
</button>

</form>

</body>
</html>