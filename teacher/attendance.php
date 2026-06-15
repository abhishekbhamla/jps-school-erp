<?php

include("../includes/config.php");

if($_SESSION['role']!="teacher"){
header("Location: ../login.php");
exit();
}

if(isset($_POST['save'])){

$student_id=$_POST['student_id'];
$date=$_POST['attendance_date'];
$status=$_POST['status'];

mysqli_query($conn,
"INSERT INTO attendance
(student_id,attendance_date,status)
VALUES
('$student_id','$date','$status')");

echo "<script>alert('Attendance Saved Successfully');</script>";

}

$students=mysqli_query($conn,
"SELECT * FROM students ORDER BY name ASC");

?>

<!DOCTYPE html>

<html>
<head>

<title>Take Attendance</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
padding:20px;
}

.box{

background:white;

padding:25px;

max-width:500px;

margin:auto;

border-radius:10px;

box-shadow:0 0 10px rgba(0,0,0,.1);

}

input,select{

width:100%;

padding:12px;

margin:10px 0;

}

button{

width:100%;

padding:12px;

background:#2563eb;

color:white;

border:none;

cursor:pointer;

}

</style>

</head>

<body>

<div class="box">

<h2>📅 Take Attendance</h2>

<form method="POST">

<label>Student</label>

<select name="student_id" required>

<option value="">
Select Student
</option>

<?php
while($row=mysqli_fetch_assoc($students)){
?>

<option value="<?php echo $row['id']; ?>">
<?php echo $row['name']; ?>
</option>

<?php
}
?>

</select>

<label>Date</label>

<input
type="date"
name="attendance_date"
required>

<label>Status</label>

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
