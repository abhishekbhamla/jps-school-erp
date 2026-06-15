<?php

include("../includes/config.php");

if($_SESSION['role']!="admin"){
header("Location: ../login.php");
exit();
}

$id=$_GET['id'];

$data=mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM teachers WHERE id='$id'"
));

if(isset($_POST['update'])){

$teacher_name=$_POST['teacher_name'];
$subject=$_POST['subject'];
$phone=$_POST['phone'];
$email=$_POST['email'];

$photo_name="";

if(!empty($_FILES['photo']['name'])){

$photo_name=time()."_".$_FILES['photo']['name'];

move_uploaded_file(
$_FILES['photo']['tmp_name'],
"../uploads/teachers/".$photo_name
);

}

if($photo_name!=""){

mysqli_query($conn,
"UPDATE teachers SET
teacher_name='$teacher_name',
photo='$photo_name',
subject='$subject',
phone='$phone',
email='$email'
WHERE id='$id'");

}else{

mysqli_query($conn,
"UPDATE teachers SET
teacher_name='$teacher_name',
subject='$subject',
phone='$phone',
email='$email'
WHERE id='$id'");

}

echo "<script>
alert('Teacher Updated Successfully');
window.location='teachers.php';
</script>";

exit();

}

?>

<!DOCTYPE html>

<html>
<head>

<title>Edit Teacher</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
padding:20px;
}

.box{
max-width:600px;
margin:auto;
background:white;
padding:25px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,.1);
}

input{
width:100%;
padding:12px;
margin:10px 0;
}

button{
width:100%;
padding:12px;
background:#2563eb;
color:white;
border:none;
cursor:pointer;
}

img{
border-radius:50%;
margin-bottom:15px;
}

</style>

</head>

<body>

<div class="box">

<h2>✏ Edit Teacher</h2>

<?php
if(!empty($data['photo'])){
?>

<img
src="../uploads/teachers/<?php echo $data['photo']; ?>"
width="100"
height="100">

<?php
}
?>

<form method="POST" enctype="multipart/form-data">

<input
type="text"
name="teacher_name"
value="<?php echo $data['teacher_name']; ?>"
required>

<input
type="text"
name="subject"
value="<?php echo $data['subject']; ?>"
required>

<input
type="text"
name="phone"
value="<?php echo $data['phone']; ?>"
required>

<input
type="email"
name="email"
value="<?php echo $data['email']; ?>"
required>

<input
type="file"
name="photo">

<button name="update">
Update Teacher
</button>

</form>

</div>

</body>
</html>
