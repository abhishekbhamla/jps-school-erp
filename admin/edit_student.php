<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../includes/config.php");

if(!isset($_GET['id'])){
    die("Student ID Missing");
}

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM students WHERE id='$id'");

if(mysqli_num_rows($result)==0){
    die("Student Not Found");
}

$data = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $name       = $_POST['name'];
    $roll_no    = $_POST['roll_no'];
    $class_name = $_POST['class_name'];
    $phone      = $_POST['phone'];

    $photo_name = $data['photo'];

    if(!empty($_FILES['photo']['name'])){

        $photo_name = time()."_".$_FILES['photo']['name'];

        move_uploaded_file(
            $_FILES['photo']['tmp_name'],
            "../uploads/students/".$photo_name
        );
    }

    $sql = "UPDATE students SET
            name='$name',
            roll_no='$roll_no',
            class_name='$class_name',
            phone='$phone',
            photo='$photo_name'
            WHERE id='$id'";

    if(mysqli_query($conn,$sql)){

        echo "<script>
        alert('Student Updated Successfully');
        window.location='students.php';
        </script>";

        exit();

    }else{

        echo mysqli_error($conn);

    }
}
?>

<!DOCTYPE html>

<html>
<head>
<title>Edit Student</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
padding:20px;
}

.box{
background:white;
padding:25px;
max-width:500px;
margin:auto;
border-radius:10px;
box-shadow:0 0 10px #ddd;
}

input{
width:100%;
padding:12px;
margin-top:10px;
margin-bottom:15px;
}

button{
background:#2563eb;
color:white;
border:none;
padding:12px 20px;
cursor:pointer;
}

img{
border-radius:10px;
margin-bottom:15px;
}

</style>

</head>

<body>

<div class="box">

<h2>Edit Student</h2>

<form method="POST" enctype="multipart/form-data">

<?php
if(!empty($data['photo'])){
?>

<img
src="../uploads/students/<?php echo $data['photo']; ?>"
width="120">

<?php
}
?>

<label>Student Photo</label> <input type="file" name="photo">

<label>Student Name</label> <input
type="text"
name="name"
value="<?php echo $data['name']; ?>"
required>

<label>Roll Number</label> <input
type="text"
name="roll_no"
value="<?php echo $data['roll_no']; ?>"
required>

<label>Class</label> <input
type="text"
name="class_name"
value="<?php echo $data['class_name']; ?>"
required>

<label>Phone</label> <input
type="text"
name="phone"
value="<?php echo $data['phone']; ?>"
required>

<button type="submit" name="update">
Update Student
</button>

</form>

</div>

</body>
</html>
