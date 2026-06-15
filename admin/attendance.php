<?php

include("../includes/config.php");

if($_SESSION['role']!="admin"){
header("Location: ../login.php");
exit();
}

if(isset($_POST['save'])){

$student_id=$_POST['student_id'];
$status=$_POST['status'];
$date=$_POST['date'];

mysqli_query($conn,

"INSERT INTO attendance
(student_id,attendance_date,status)

VALUES

('$student_id','$date','$status')"

);

echo "<script>alert('Attendance Saved');</script>";

}

$students=mysqli_query($conn,
"SELECT * FROM students");

?>

<!DOCTYPE html>
<html>
<head>

<title>Attendance</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
padding:20px;
}

.box{
background:white;
padding:20px;
border-radius:10px;
}

input,select{
width:100%;
padding:12px;
margin-top:10px;
margin-bottom:10px;
}

button{
background:#2563eb;
color:white;
padding:12px;
border:none;
cursor:pointer;
}

</style>

</head>

<body>

<div class="box">

<h2>Mark Attendance</h2>

<form method="POST">

<select name="student_id">

<?php
while($s=mysqli_fetch_assoc($students)){
?>

<option value="<?php echo $s['id']; ?>">

<?php echo $s['name']; ?>

</option>

<?php
}
?>

</select>

<input
type="date"
name="date"
required>

<select name="status">

<option value="Present">
Present
</option>

<option value="Absent">
Absent
</option>

</select>

<button name="save">
Save Attendance
</button>

</form>

</div>

</body>
</html>