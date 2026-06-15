<?php

include("../includes/config.php");

$result = mysqli_query(
$conn,
"SELECT * FROM homework
ORDER BY due_date DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Homework</title>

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

.subject{
color:#2563eb;
font-weight:bold;
font-size:18px;
margin-bottom:10px;
}

.date{
color:red;
font-weight:bold;
margin-top:10px;
}

</style>

</head>

<body>

<h2>📚 Homework</h2>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<div class="card">

<div class="subject">
<?php echo $row['subject']; ?>
</div>

<p>
<?php echo $row['homework']; ?>
</p>

<div class="date">
Due Date:
<?php echo $row['due_date']; ?>
</div>

</div>

<?php } ?>

</body>
</html>