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

$student_id = $student['id'];

$result = mysqli_query(
$conn,
"SELECT * FROM attendance
WHERE student_id='$student_id'
ORDER BY attendance_date DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>My Attendance</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
padding:20px;
}

table{
width:100%;
background:white;
border-collapse:collapse;
}

th,td{
padding:12px;
border:1px solid #ddd;
}

th{
background:#2563eb;
color:white;
}

</style>

</head>

<body>

<h2>My Attendance</h2>

<table>

<tr>

<th>Date</th>
<th>Status</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td>

<?php
echo $row['attendance_date'];
?>

</td>

<td>

<?php
echo $row['status'];
?>

</td>

</tr>

<?php
}
?>

</table>

</body>
</html>