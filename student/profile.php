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

?>

<!DOCTYPE html>
<html>
<head>

<title>My Profile</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial, sans-serif;
}

body{
background:#f4f6f9;
padding:20px;
}

.profile-card{

max-width:800px;
margin:auto;

background:white;

border-radius:15px;

padding:30px;

box-shadow:0 5px 20px rgba(0,0,0,0.1);

}

.header{

text-align:center;
margin-bottom:30px;

}

.avatar{

width:120px;
height:120px;

border-radius:50%;

background:#2563eb;

color:white;

font-size:40px;

display:flex;

align-items:center;

justify-content:center;

margin:auto;

}

.header h2{
margin-top:15px;
}

table{

width:100%;
border-collapse:collapse;

}

table td{

padding:15px;
border-bottom:1px solid #ddd;

}

.label{

font-weight:bold;
width:200px;

}

.back-btn{

display:inline-block;

margin-top:20px;

padding:10px 20px;

background:#2563eb;

color:white;

text-decoration:none;

border-radius:5px;

}

</style>

</head>

<body>

<div class="profile-card">

<div class="header">

<div class="avatar">

<?php echo strtoupper(substr($student['name'],0,1)); ?>

</div>

<h2>

<?php echo $student['name']; ?>

</h2>

</div>

<table>

<tr>
<td class="label">Student Name</td>
<td><?php echo $student['name']; ?></td>
</tr>

<tr>
<td class="label">Roll Number</td>
<td><?php echo $student['roll_no']; ?></td>
</tr>

<tr>
<td class="label">Class</td>
<td><?php echo $student['class_name']; ?></td>
</tr>

<tr>
<td class="label">Section</td>
<td><?php echo $student['section']; ?></td>
</tr>

<tr>
<td class="label">Phone</td>
<td><?php echo $student['phone']; ?></td>
</tr>

<tr>
<td class="label">Address</td>
<td><?php echo $student['address']; ?></td>
</tr>

<tr>
<td class="label">Date Of Birth</td>
<td><?php echo $student['dob']; ?></td>
</tr>

<tr>
<td class="label">Gender</td>
<td><?php echo $student['gender']; ?></td>
</tr>

</table>

<a href="dashboard.php" class="back-btn">
⬅ Back To Dashboard
</a>

</div>

</body>
</html>