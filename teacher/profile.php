<?php

include("../includes/config.php");

if($_SESSION['role']!="teacher"){
header("Location: ../login.php");
exit();
}

$user_id=$_SESSION['id'];

$data=mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM teachers
WHERE user_id='$user_id'"
));

?>

<!DOCTYPE html>

<html>
<head>

<title>Teacher Profile</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
padding:30px;
}

.card{

max-width:500px;

margin:auto;

background:white;

padding:30px;

border-radius:15px;

box-shadow:0 0 15px rgba(0,0,0,.1);

}

.avatar{

width:100px;
height:100px;

border-radius:50%;

background:#2563eb;

color:white;

font-size:40px;

display:flex;
justify-content:center;
align-items:center;

margin:auto;

margin-bottom:20px;

}

h2{
text-align:center;
}

.row{

padding:12px 0;

border-bottom:1px solid #eee;

}

.label{
font-weight:bold;
color:#2563eb;
}

</style>

</head>

<body>

<div class="card">

<div class="avatar">

<?php
echo strtoupper(substr($data['teacher_name'],0,1));
?>

</div>

<h2>
<?php echo $data['teacher_name']; ?>
</h2>

<div class="row">
<span class="label">Subject:</span>
<?php echo $data['subject']; ?>
</div>

<div class="row">
<span class="label">Phone:</span>
<?php echo $data['phone']; ?>
</div>

<div class="row">
<span class="label">Email:</span>
<?php echo $data['email']; ?>
</div>

</div>

</body>
</html>
