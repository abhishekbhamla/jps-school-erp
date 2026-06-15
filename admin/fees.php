<?php

include("../includes/config.php");

if($_SESSION['role']!="admin"){
header("Location: ../login.php");
exit();
}

if(isset($_POST['save'])){

$student_id=$_POST['student_id'];
$amount=$_POST['amount'];
$status=$_POST['status'];
$date=$_POST['payment_date'];

mysqli_query($conn,

"INSERT INTO fees
(student_id,amount,status,payment_date)

VALUES

('$student_id','$amount','$status','$date')"

);

echo "<script>alert('Fee Record Saved');</script>";

}

$students=mysqli_query($conn,"SELECT * FROM students");

?>

<!DOCTYPE html>
<html>
<head>
<title>Fees Management</title>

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
max-width:600px;
margin:auto;
}

input,select{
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

<h2>Student Fees</h2>

<form method="POST">

<select name="student_id">

<?php
while($s=mysqli_fetch_assoc($students)){
?>

<option value="<?php echo $s['id']; ?>">
<?php echo $s['name']; ?>
</option>

<?php
}
?>

</select>

<input
type="number"
name="amount"
placeholder="Fees Amount"
required>

<input
type="date"
name="payment_date"
required>

<select name="status">

<option value="Paid">
Paid
</option>

<option value="Pending">
Pending
</option>

</select>

<button name="save">
Save Fee Record
</button>

</form>

</div>

</body>
</html>