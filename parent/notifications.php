<?php

include("../includes/config.php");

$result = mysqli_query(
$conn,
"SELECT * FROM notifications
ORDER BY created_at DESC"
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

border-left:5px solid #2563eb;

border-radius:10px;

box-shadow:0 0 10px rgba(0,0,0,.1);

}

.title{
font-size:18px;
font-weight:bold;
margin-bottom:10px;
color:#2563eb;
}

.date{
margin-top:10px;
color:gray;
font-size:13px;
}

</style>

</head>

<body>

<h2>🔔 School Notifications</h2>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<div class="card">

<div class="title">
<?php echo $row['title']; ?>
</div>

<div>
<?php echo $row['message']; ?>
</div>

<div class="date">
<?php echo $row['created_at']; ?>
</div>

</div>

<?php } ?>

</body>
</html>