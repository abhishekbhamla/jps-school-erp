<?php

include("../includes/config.php");

if($_SESSION['role']!="teacher"){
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
('$student_id','$subject','$marks','$total_marks','$exam_name')");

echo "<script>alert('Result Added Successfully');</script>";

}

$students=mysqli_query($conn,
"SELECT * FROM students ORDER BY name ASC");

?>

<!DOCTYPE html>

<html>
<head>

<title>Add Results</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
padding:20px;
}

.box{

background:white;

padding:25px;

max-width:600px;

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

<h2>📊 Add Student Result</h2>

<form method="POST">

<label>Student</label>

<select name="student_id" required>

<option value="">Select Student</option>

<?php while($row=mysqli_fetch_assoc($students)){ ?>

<option value="<?php echo $row['id']; ?>">
<?php echo $row['name']; ?>
</option>

<?php } ?>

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
