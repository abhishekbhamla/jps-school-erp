<?php
include("includes/config.php");

if(isset($_POST['login'])){

$email=$_POST['email'];
$password=$_POST['password'];

$query=mysqli_query(
$conn,
"SELECT * FROM users
WHERE email='$email'
AND password='$password'"
);

if(mysqli_num_rows($query)>0){

$user=mysqli_fetch_assoc($query);

$_SESSION['id']=$user['id'];
$_SESSION['name']=$user['name'];
$_SESSION['role']=$user['role'];

if($user['role']=="admin"){
header("Location: admin/dashboard.php");
exit();
}

if($user['role']=="student"){
header("Location: student/dashboard.php");
exit();
}

if($user['role']=="teacher"){
header("Location: teacher/dashboard.php");
exit();
}

$error="Role Not Found";

}else{

$error="Invalid Email Or Password";

}

}
?>

<!DOCTYPE html>

<html>
<head>
<title>School ERP Login</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
margin:0;
}

.box{
width:350px;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 0 10px #ddd;
}

h2{
text-align:center;
margin-bottom:20px;
}

input{
width:100%;
padding:12px;
margin:10px 0;
box-sizing:border-box;
}

button{
width:100%;
padding:12px;
background:#2563eb;
color:white;
border:none;
cursor:pointer;
border-radius:5px;
}

button:hover{
background:#1d4ed8;
}

.error{
color:red;
margin-bottom:10px;
text-align:center;
}

</style>

</head>

<body>

<div class="box">

<h2>School ERP Login</h2>

<?php
if(isset($error)){
echo "<div class='error'>$error</div>";
}
?>

<form method="POST">

<input
type="email"
name="email"
placeholder="Email"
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
