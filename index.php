<?php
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
}

.header{
background:#1e3a8a;
color:white;
padding:15px 50px;
display:flex;
justify-content:space-between;
align-items:center;
}

.logo{
display:flex;
align-items:center;
gap:10px;
}

.logo img{
width:60px;
height:60px;
border-radius:50%;
background:white;
padding:5px;
}

.hero{
background:linear-gradient(rgba(0,0,0,.5),rgba(0,0,0,.5)),
url("assets/school.png");
background-size:cover;
background-position:center;
height:500px;
display:flex;
justify-content:center;
align-items:center;
text-align:center;
color:white;
padding:20px;
}

.hero h1{
font-size:50px;
margin-bottom:15px;
}

.hero p{
font-size:20px;
margin-bottom:20px;
}

.btn{
display:inline-block;
padding:12px 25px;
background:#2563eb;
color:white;
text-decoration:none;
border-radius:8px;
margin:5px;
}

.section{
padding:60px 20px;
text-align:center;
}

.cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:20px;
margin-top:30px;
}

.card{
background:white;
padding:25px;
border-radius:15px;
box-shadow:0 3px 10px rgba(0,0,0,.08);
}

.footer{
background:#1e3a8a;
color:white;
text-align:center;
padding:20px;
margin-top:40px;
}

</style>

</head>

<body>

<div class="header">

<div class="logo">

<img src="assets/logo.png">

<div>
<h2>Jyoti Public School</h2>
<p>Bahrola, Palwal</p>
</div>

</div>

</div>

<div class="hero">

<div>

<h1>Welcome to Jyoti Public School ERP</h1>

<p>Smart Education • Smart Management • Smart Future</p>

<a href="login.php" class="btn">Student/Admin Login</a>

<a href="parent_login.php" class="btn">Parent Login</a>

</div>

</div>

<div class="section">

<h2>Our Facilities</h2>

<div class="cards">

<div class="card">
<h3>🎓 Quality Education</h3>
<p>Modern teaching methods and experienced faculty.</p>
</div>

<div class="card">
<h3>💻 Smart ERP</h3>
<p>Attendance, Results, Homework and Fees online.</p>
</div>

<div class="card">
<h3>🏫 Safe Campus</h3>
<p>Secure and student-friendly environment.</p>
</div>

</div>

</div>

<div class="section">

<h2>Contact Us</h2>

<p><b>School:</b> Jyoti Public School</p>
<p><b>Address:</b> Bahrola, Palwal</p>
<p><b>Phone:</b> 9992453094</p>
<p><b>Email:</b> abhishekgurjar3094@gmail.com</p>

</div>

<div class="footer">

© 2025 Jyoti Public School ERP | All Rights Reserved

</div>

</body>
</html>
