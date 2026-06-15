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
"SELECT * FROM results
WHERE student_id='$student_id'
ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>My Results</title>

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
text-align:center;
}

th{
background:#2563eb;
color:white;
}

</style>

</head>

<body>

<h2>My Results</h2>

<table>

<tr>

<th>Exam</th>
<th>Subject</th>
<th>Marks</th>
<th>Total</th>
<th>Percentage</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($result)){

$percentage=($row['marks']/$row['total_marks'])*100;

?>

<tr>

<td><?php echo $row['exam_name']; ?></td>

<td><?php echo $row['subject']; ?></td>

<td><?php echo $row['marks']; ?></td>

<td><?php echo $row['total_marks']; ?></td>

<td><?php echo round($percentage,2); ?>%</td>

</tr>

<?php
}
?>

</table>

</body>
</html>