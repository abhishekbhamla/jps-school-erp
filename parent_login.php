<?php

session_start();
include("includes/config.php");

if(isset($_POST['login'])){

$email=$_POST['email'];
$password=$_POST['password'];

$query=mysqli_query($conn,
"SELECT * FROM parents
WHERE email='$email'
AND password='$password'");

if(mysqli_num_rows($query)>0){

$parent=mysqli_fetch_assoc($query);

$_SESSION['parent_id']=$parent['id'];
$_SESSION['student_id']=$parent['student_id'];
$_SESSION['parent_name']=$parent['parent_name'];

header("Location: parent/dashboard.php");
exit();

}else{
$error="Invalid Email Or Password";
}

}

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Parent Login</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

body{

height:100vh;

display:flex;

justify-content:center;

align-items:center;

background:linear-gradient(135deg,#2563eb,#1e3a8a);

}

.box{

width:380px;

background:white;

padding:35px;

border-radius:20px;

box-shadow:0 10px 30px rgba(0,0,0,.15);

}

.logo{
font-size:60px;
text-align:center;
margin-bottom:10px;
}

h2{
text-align:center;
margin-bottom:5px;
}

.sub{
text-align:center;
color:#666;
margin-bottom:25px;
}

input{

width:100%;

padding:12px;

margin-bottom:15px;

border:1px solid #ddd;

border-radius:8px;

}

button{

width:100%;

padding:12px;

background:#2563eb;

color:white;

border:none;

border-radius:8px;

cursor:pointer;

font-size:16px;

font-weight:bold;

}

.error{

background:#fee2e2;

color:#dc2626;

padding:10px;

margin-bottom:15px;

border-radius:8px;

text-align:center;

}

</style>

</head>

<body>

<div class="box">

<div class="logo">👨‍👩‍👦</div>

<h2>Parent Portal</h2>

<p class="sub">School ERP System</p>

<?php
if(isset($error)){
echo "<div class='error'>$error</div>";
}
?>

<form method="POST">

<input
type="email"
name="email"
placeholder="Email Address"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<button name="login">
Login
</button>

</form>

</div>

</body>
</html>