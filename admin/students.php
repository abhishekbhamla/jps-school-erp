<?php
include("../includes/config.php");

$result = mysqli_query($conn,"SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
<title>Students</title>
<style>
body{font-family:Arial;background:#f4f6f9;padding:20px;}
table{
width:100%;
background:white;
border-collapse:collapse;
}
th,td{
padding:12px;
border:1px solid #ddd;
}
th{
background:#2563eb;
color:white;
}
.btn{
padding:10px 15px;
background:#2563eb;
color:white;
text-decoration:none;
}
</style>
</head>
<body>

<h2>Students Management</h2>

<a href="add_student.php" class="btn">Add Student</a>

<br><br>

<table>

<tr>
<th>ID</th>
<th>Roll No</th>
<th>Name</th>
<th>Class</th>
<th>Phone</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['roll_no']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['class_name']; ?></td>
<td><?php echo $row['phone']; ?></td>

<td>

<a href="edit_student.php?id=<?php echo $row['id']; ?>">
Edit
</a>

|

<a href="delete_student.php?id=<?php echo $row['id']; ?>">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</body>
</html>