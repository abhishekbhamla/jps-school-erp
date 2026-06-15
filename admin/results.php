<?php

include("../includes/config.php");

if($_SESSION['role']!="admin"){
header("Location: ../login.php");
exit();
}

if(isset($_POST['save'])){

$student_id=$_POST['student_id'];
$subject=$_POST['subject'];
$marks=$_POST['marks'];
$total_marks=$_POST['total_marks'];
$exam_name=$_POST['exam_name'];

mysqli_query($conn,

"INSERT INTO results
(student_id,subject,marks,total_marks,exam_name)

VALUES

('$student_id','$subject','$marks','$total_marks','$exam_name')"

);

echo "<script>alert('Result Added Successfully');</script>";

}

$students=mysqli_query($conn,
"SELECT * FROM students");

?>

<!DOCTYPE html>
<html>
<head>

<title>Results Management</title>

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
max-width:600px;
margin:auto;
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
border:none;
padding:12px;
cursor:pointer;
width:100%;
}

</style>

</head>

<body>

<div class="box">

<h2>Add Student Result</h2>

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
type="text"
name="exam_name"
placeholder="Exam Name"
required>

<input
type="text"
name="subject"
placeholder="Subject"
required>

<input
type="number"
name="marks"
placeholder="Obtained Marks"
required>

<input
type="number"
name="total_marks"
placeholder="Total Marks"
required>

<button name="save">
Save Result
</button>

</form>

</div>

</body>
</html>