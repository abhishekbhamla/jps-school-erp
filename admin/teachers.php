<?php

include("../includes/config.php");

if($_SESSION['role']!="admin"){
header("Location: ../login.php");
exit();
}

$teachers=mysqli_query(
$conn,
"SELECT * FROM teachers ORDER BY id DESC"
);

?>

<!DOCTYPE html>

<html>
<head>

<title>Manage Teachers</title>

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
box-shadow:0 0 10px rgba(0,0,0,.1);
}

h2{
margin-bottom:20px;
}

table{
width:100%;
border-collapse:collapse;
}

table th,
table td{
padding:12px;
border:1px solid #ddd;
text-align:center;
}

th{
background:#2563eb;
color:white;
}

img{
border-radius:50%;
object-fit:cover;
}

.back{
display:inline-block;
margin-bottom:15px;
padding:10px 15px;
background:#2563eb;
color:white;
text-decoration:none;
border-radius:5px;
}

.add{
display:inline-block;
margin-bottom:15px;
margin-left:10px;
padding:10px 15px;
background:#16a34a;
color:white;
text-decoration:none;
border-radius:5px;
}

.edit{
color:#2563eb;
text-decoration:none;
font-weight:bold;
}

.delete{
color:red;
text-decoration:none;
font-weight:bold;
}

</style>

</head>

<body>

<a href="dashboard.php" class="back">
⬅ Back Dashboard
</a>

<a href="add_teacher.php" class="add">
➕ Add Teacher
</a>

<div class="box">

<h2>👨‍🏫 Manage Teachers</h2>

<table>

<tr>
<th>ID</th>
<th>Photo</th>
<th>Name</th>
<th>Subject</th>
<th>Phone</th>
<th>Email</th>
<th>Actions</th>
</tr>

<?php while($row=mysqli_fetch_assoc($teachers)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>

<?php

if(!empty($row['photo'])){

?>

<img
src="../uploads/teachers/<?php echo $row['photo']; ?>"
width="60"
height="60">

<?php

}else{

echo "No Photo";

}

?>

</td>

<td><?php echo $row['teacher_name']; ?></td>

<td><?php echo $row['subject']; ?></td>

<td><?php echo $row['phone']; ?></td>

<td><?php echo $row['email']; ?></td>

<td>

<a
class="edit"
href="edit_teacher.php?id=<?php echo $row['id']; ?>">
✏ Edit </a>

|

<a
class="delete"
onclick="return confirm('Delete Teacher?')"
href="delete_teacher.php?id=<?php echo $row['id']; ?>">
🗑 Delete </a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>
