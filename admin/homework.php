<?php

include("../includes/config.php");

if($_SESSION['role']!="admin"){
header("Location: ../login.php");
exit();
}

if(isset($_POST['save'])){

$class_name=$_POST['class_name'];
$subject=$_POST['subject'];
$homework=$_POST['homework'];
$due_date=$_POST['due_date'];

mysqli_query($conn,

"INSERT INTO homework
(class_name,subject,homework,due_date)

VALUES

('$class_name','$subject','$homework','$due_date')"

);

echo "<script>alert('Homework Added Successfully');</script>";

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Homework Management</title>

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
max-width:700px;
margin:auto;
}

input,textarea{
width:100%;
padding:12px;
margin-top:10px;
margin-bottom:10px;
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

<h2>Add Homework</h2>

<form method="POST">

<input
type="text"
name="class_name"
placeholder="Class"
required>

<input
type="text"
name="subject"
placeholder="Subject"
required>

<textarea
name="homework"
rows="5"
placeholder="Homework Details"
required>
</textarea>

<input
type="date"
name="due_date"
required>

<button name="save">
Save Homework
</button>

</form>

</div>

</body>
</html>