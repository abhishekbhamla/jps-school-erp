<?php

include("../includes/config.php");

if($_SESSION['role']!="student"){
header("Location: ../login.php");
exit();
}

$user_id = $_SESSION['id'];

$student = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM students
WHERE user_id='$user_id'"
));

$class_name = $student['class_name'];

$result = mysqli_query(
$conn,
"SELECT * FROM homework
WHERE class_name='$class_name'
ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Homework</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
padding:20px;
}

.card{

background:white;

padding:20px;

margin-bottom:15px;

border-radius:10px;

box-shadow:0 0 10px rgba(0,0,0,.1);

}

.subject{
color:#2563eb;
font-weight:bold;
}

</style>

</head>

<body>

<h2>Homework</h2>

<?php

while($row=mysqli_fetch_assoc($result)){

?>

<div class="card">

<p class="subject">

<?php echo $row['subject']; ?>

</p>

<p>

<?php echo $row['homework']; ?>

</p>

<p>

<b>Class:</b>

<?php echo $row['class_name']; ?>

</p>

<p>

<b>Due Date:</b>

<?php echo $row['due_date']; ?>

</p>

</div>

<?php
}
?>

</body>
</html>