<?php

include("../includes/config.php");

$student_id=$_SESSION['student_id'];

$result=mysqli_query(
$conn,
"SELECT * FROM attendance
WHERE student_id='$student_id'
ORDER BY attendance_date DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Attendance</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
padding:20px;
}

h2{
margin-bottom:20px;
}

table{

width:100%;
background:white;

border-collapse:collapse;

box-shadow:0 0 10px rgba(0,0,0,.1);

}

th{

background:#2563eb;

color:white;

padding:12px;

}

td{

padding:12px;

border-bottom:1px solid #ddd;

}

.present{
color:green;
font-weight:bold;
}

.absent{
color:red;
font-weight:bold;
}

</style>

</head>

<body>

<h2>📅 Child Attendance</h2>

<table>

<tr>
<th>Date</th>
<th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td>
<?php echo $row['attendance_date']; ?>
</td>

<td>

<?php

if($row['status']=="Present"){
echo "<span class='present'>Present</span>";
}else{
echo "<span class='absent'>Absent</span>";
}

?>

</td>

</tr>

<?php } ?>

</table>

</body>
</html>