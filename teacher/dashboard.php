<?php

include("../includes/config.php");

if($_SESSION['role']!="teacher"){
header("Location: ../login.php");
exit();
}

?>

<!DOCTYPE html>

<html>
<head>

<title>Teacher Dashboard</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
padding:20px;
}

h2{
margin-bottom:20px;
}

.grid{

display:grid;

grid-template-columns:repeat(auto-fit,minmax(220px,1fr));

gap:20px;

}

.card{

background:white;

padding:25px;

border-radius:12px;

text-align:center;

text-decoration:none;

color:black;

box-shadow:0 0 10px rgba(0,0,0,.1);

}

.card:hover{
transform:translateY(-3px);
}

.icon{
font-size:40px;
margin-bottom:10px;
}

</style>

</head>

<body>

<h2>👨‍🏫 Teacher Dashboard</h2>

<div class="grid">

<a href="attendance.php" class="card">
<div class="icon">📅</div>
Take Attendance
</a>

<a href="homework.php" class="card">
<div class="icon">📚</div>
Add Homework
</a>

<a href="results.php" class="card">
<div class="icon">📊</div>
Add Results
</a>

<a href="profile.php" class="card">
<div class="icon">👤</div>
My Profile
</a>

</div>

</body>
</html>
