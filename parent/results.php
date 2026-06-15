<?php

include("../includes/config.php");

$student_id = $_SESSION['student_id'];

$result = mysqli_query(
$conn,
"SELECT * FROM results
WHERE student_id='$student_id'
ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Results</title>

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
background:#2563eb;
color:white;
padding:12px;
}

td{
padding:12px;
border-bottom:1px solid #ddd;
}

</style>

</head>

<body>

<h2>📊 Child Results</h2>

<table>

<tr>
<th>Exam</th>
<th>Subject</th>
<th>Marks</th>
<th>Total Marks</th>
<th>Percentage</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td>
<?php echo $row['exam_name']; ?>
</td>

<td>
<?php echo $row['subject']; ?>
</td>

<td>
<?php echo $row['marks']; ?>
</td>

<td>
<?php echo $row['total_marks']; ?>
</td>

<td>

<?php

$per = 0;

if($row['total_marks'] > 0){
$per = ($row['marks']/$row['total_marks'])*100;
}

echo round($per,2)."%";

?>

</td>

</tr>

<?php } ?>

</table>

</body>
</html>