<?php

include("../includes/config.php");

if(!isset($_SESSION['role']) || $_SESSION['role']!="student"){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['id'];

$result = mysqli_query(
$conn,
"SELECT * FROM students WHERE user_id='$user_id'"
);

$student = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>

<title>Student ID Card</title>

<style>

body{
margin:0;
padding:30px;
font-family:Arial,sans-serif;
background:#f4f6f9;
display:flex;
justify-content:center;
}

.id-card{

width:400px;
background:white;

border-radius:20px;
overflow:hidden;

box-shadow:0 5px 20px rgba(0,0,0,.15);

border:2px solid #2563eb;

}

.header{

background:linear-gradient(135deg,#1e40af,#2563eb);

color:white;

text-align:center;

padding:20px;

}

.school-logo{

width:90px;
height:90px;

border-radius:50%;

background:white;

padding:5px;

margin-bottom:10px;

object-fit:cover;

}

.header h2{

margin:5px 0;

font-size:24px;

font-weight:bold;

}

.header p{

margin:3px 0;

font-size:13px;

}

.photo{

width:120px;
height:120px;

border-radius:50%;

overflow:hidden;

border:4px solid #2563eb;

margin:20px auto;

background:#eee;

display:flex;
justify-content:center;
align-items:center;

font-size:40px;
font-weight:bold;

}

.photo img{

width:100%;
height:100%;
object-fit:cover;

}

.content{

padding:20px;

}

.row{

padding:10px 0;

border-bottom:1px solid #eee;

}

.label{

font-weight:bold;

color:#2563eb;

}

.footer{

padding:15px;

text-align:center;

font-size:13px;

color:#555;

}

.print-btn{

width:100%;

padding:14px;

background:#16a34a;

color:white;

border:none;

font-size:16px;

cursor:pointer;

}

.print-btn:hover{

background:#15803d;

}

@media print{

.print-btn{
display:none;
}

body{
background:white;
padding:0;
}

}

</style>

</head>

<body>

<div class="id-card">

<div class="header">

<img
src="../assets/logo.png"
class="school-logo"
alt="School Logo">

<h2>JYOTI PUBLIC SCHOOL</h2>

<p>Bahrola, Palwal</p>

<p>📞 9992453094</p>

<p>📧 abhishekgurjar3094@gmail.com</p>

<p><b>STUDENT IDENTITY CARD</b></p>

</div>

<div class="photo">

<?php

if(!empty($student['photo'])){

echo "<img src='../uploads/students/".$student['photo']."' alt='Student'>";

}else{

echo strtoupper(substr($student['name'],0,1));

}

?>

</div>

<div class="content">

<div class="row">
<span class="label">Name:</span>
<?php echo $student['name']; ?>
</div>

<div class="row">
<span class="label">Roll No:</span>
<?php echo $student['roll_no']; ?>
</div>

<div class="row">
<span class="label">Class:</span>
<?php echo $student['class_name']; ?>
</div>

<div class="row">
<span class="label">Section:</span>
<?php echo $student['section']; ?>
</div>

<div class="row">
<span class="label">Phone:</span>
<?php echo $student['phone']; ?>
</div>

</div>

<div class="footer">

<hr>

<p><b>Principal Signature</b></p>

<p>Jyoti Public School</p>

<p>Bahrola, Palwal</p>

<p><b>Academic Session 2025-26</b></p>

</div>

<button
class="print-btn"
onclick="window.print()">
🖨 Print ID Card
</button>

</div>

</body>
</html>