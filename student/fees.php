<?php

include("../includes/config.php");

if($_SESSION['role']!="student"){
header("Location: ../login.php");
exit();
}

$user_id = $_SESSION['id'];

$student = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM students
WHERE user_id='$user_id'"
));

$student_id = $student['id'];

$result = mysqli_query(
$conn,
"SELECT * FROM fees
WHERE student_id='$student_id'
ORDER BY id DESC"
);


?>

<!DOCTYPE html>
<html>
<head>

<title>My Fees</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
padding:20px;
}

table{
width:100%;
background:white;
border-collapse:collapse;
}

th,td{
padding:12px;
border:1px solid #ddd;
text-align:center;
}

th{
background:#2563eb;
color:white;
}

.paid{
color:green;
font-weight:bold;
}

.pending{
color:red;
font-weight:bold;
}

</style>

</head>

<body>

<h2>Fees Status</h2>

<table>

<tr>
<th>Amount</th>
<th>Status</th>
<th>Payment Date</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result)){
?>

<tr>

<td>
₹<?php echo $row['amount']; ?>
</td>

<td>

<?php

if($row['status']=="Paid"){
echo "<span class='paid'>Paid</span>";
}else{
echo "<span class='pending'>Pending</span>";
}

?>

</td>

<td>
<?php echo $row['payment_date']; ?>
</td>

</tr>

<?php
}
?>

</table>

</body>
</html>