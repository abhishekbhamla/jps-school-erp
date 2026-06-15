<?php

include("../includes/config.php");

if($_SESSION['role']!="admin"){
header("Location: ../login.php");
exit();
}

if(isset($_POST['save'])){

$title=$_POST['title'];
$message=$_POST['message'];

mysqli_query($conn,

"INSERT INTO notifications
(title,message)

VALUES

('$title','$message')"

);

echo "<script>alert('Notification Sent Successfully');</script>";

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Notifications</title>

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

<h2>Send Notification</h2>

<form method="POST">

<input
type="text"
name="title"
placeholder="Notification Title"
required>

<textarea
name="message"
rows="5"
placeholder="Notification Message"
required>
</textarea>

<button name="save">

Send Notification

</button>

</form>

</div>

</body>
</html>