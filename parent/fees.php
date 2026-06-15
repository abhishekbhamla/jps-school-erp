<?php

include("../includes/config.php");

$student_id = $_SESSION['student_id'];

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

<title>Fees Details</title>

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
box-shadow:0 0 10px rgba(0,0,0,.1);
}

th{
background:#16a34a;
color:white;
padding:12px;
}

td{
padding:12px;
border-bottom:1px solid #ddd;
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

<h2>💰 Child Fee Details</h2>

<table>

<tr>
<th>Amount</th>
<th>Status</th>
<th>Payment Date</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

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

<?php } ?>

</table>

</body>
</html>