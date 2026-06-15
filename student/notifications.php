<?php

include("../includes/config.php");

if($_SESSION['role']!="student"){
header("Location: ../login.php");
exit();
}

$result=mysqli_query($conn,

"SELECT * FROM notifications
ORDER BY id DESC"

);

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

.card{

background:white;

padding:20px;

margin-bottom:15px;

border-radius:10px;

box-shadow:0 0 10px rgba(0,0,0,.1);

}

.date{

color:gray;
font-size:13px;

}

</style>

</head>

<body>

<h2>Notifications</h2>

<?php

while($row=mysqli_fetch_assoc($result)){

?>

<div class="card">

<h3>

<?php
echo $row['title'];
?>

</h3>

<p>

<?php
echo $row['message'];
?>

</p>

<p class="date">

<?php
echo $row['created_at'];
?>

</p>

</div>

<?php
}
?>

</body>
</html>