<?php

include("../includes/config.php");

if($_SESSION['role']!="admin"){
header("Location: ../login.php");
exit();
}

$students=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM students"));
$teachers=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM teachers"));
$parents=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM parents"));
$attendance=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM attendance"));
$results=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM results"));
$fees=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM fees"));
$notifications=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM notifications"));
$homework=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM homework"));

?>

<!DOCTYPE html>

<html>
<head>

<title>Jyoti Public School ERP</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

body{
background:#f4f6f9;
display:flex;
}

.sidebar{
width:250px;
background:#1e3a8a;
height:100vh;
position:fixed;
left:0;
top:0;
padding:20px;
color:white;
}

.logo{
text-align:center;
margin-bottom:25px;
}

.logo img{
width:80px;
height:80px;
border-radius:50%;
background:white;
padding:5px;
}

.logo h2{
margin-top:10px;
font-size:20px;
}

.sidebar a{
display:block;
color:white;
text-decoration:none;
padding:12px;
margin:8px 0;
border-radius:8px;
transition:.3s;
}

.sidebar a:hover{
background:#2563eb;
}

.main{
margin-left:250px;
width:100%;
padding:20px;
}

.header{
background:white;
padding:20px;
border-radius:15px;
box-shadow:0 3px 10px rgba(0,0,0,.08);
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
border-radius:15px;
text-align:center;
box-shadow:0 3px 10px rgba(0,0,0,.08);
}

.icon{
font-size:40px;
}

.number{
font-size:30px;
font-weight:bold;
color:#2563eb;
margin-top:10px;
}

.title{
margin-top:10px;
color:#555;
}

@media(max-width:768px){

.sidebar{
width:100%;
height:auto;
position:relative;
}

.main{
margin-left:0;
}

body{
display:block;
}

}

</style>

</head>

<body>

<div class="sidebar">

<div class="logo">

<img src="../assets/logo.png">

<h2>Jyoti Public School</h2>

<p>ERP System</p>

</div>

<a href="dashboard.php">🏠 Dashboard</a> <a href="students.php">🎓 Students</a> <a href="teachers.php">👨‍🏫 Teachers</a> <a href="attendance.php">📅 Attendance</a> <a href="results.php">📊 Results</a> <a href="fees.php">💰 Fees</a> <a href="notifications.php">🔔 Notifications</a> <a href="homework.php">📚 Homework</a> <a href="../logout.php">🚪 Logout</a>

</div>

<div class="main">

<div class="header">

<h1>🏫 Admin Dashboard</h1>

<p>Welcome, <?php echo $_SESSION['name']; ?></p>

</div>

<div class="grid">

<div class="card">
<div class="icon">🎓</div>
<div class="number"><?php echo $students; ?></div>
<div class="title">Students</div>
</div>

<div class="card">
<div class="icon">👨‍🏫</div>
<div class="number"><?php echo $teachers; ?></div>
<div class="title">Teachers</div>
</div>

<div class="card">
<div class="icon">👪</div>
<div class="number"><?php echo $parents; ?></div>
<div class="title">Parents</div>
</div>

<div class="card">
<div class="icon">📅</div>
<div class="number"><?php echo $attendance; ?></div>
<div class="title">Attendance</div>
</div>

<div class="card">
<div class="icon">📊</div>
<div class="number"><?php echo $results; ?></div>
<div class="title">Results</div>
</div>

<div class="card">
<div class="icon">💰</div>
<div class="number"><?php echo $fees; ?></div>
<div class="title">Fees</div>
</div>

<div class="card">
<div class="icon">🔔</div>
<div class="number"><?php echo $notifications; ?></div>
<div class="title">Notifications</div>
</div>

<div class="card">
<div class="icon">📚</div>
<div class="number"><?php echo $homework; ?></div>
<div class="title">Homework</div>
</div>

</div>

</div>

</body>
</html>
