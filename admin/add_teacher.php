<?php

include("../includes/config.php");

if($_SESSION['role']!="admin"){
header("Location: ../login.php");
exit();
}

if(isset($_POST['save'])){

$teacher_name=$_POST['teacher_name'];
$subject=$_POST['subject'];
$phone=$_POST['phone'];
$email=$_POST['email'];
$password=$_POST['password'];

$check=mysqli_query(
$conn,
"SELECT * FROM users WHERE email='$email'"
);

if(mysqli_num_rows($check)>0){

echo "<script>alert('Email Already Exists');</script>";

}else{

    $photo="";

    if(!empty($_FILES['photo']['name'])){
    
    $photo=time()."_".$_FILES['photo']['name'];
    
    $target="../uploads/teachers/".$photo;
    
    $photo="";

    if(!empty($_FILES['photo']['name'])){
    
    $upload_dir=dirname(__DIR__)."/uploads/teachers/";
    
    if(!file_exists($upload_dir)){
    mkdir($upload_dir,0777,true);
    }
    
    $photo=time()."_".basename($_FILES['photo']['name']);
    
    move_uploaded_file(
    $_FILES['photo']['tmp_name'],
    $upload_dir.$photo
    );
    
    }
    
    
    }
    

mysqli_query($conn,
"INSERT INTO users
(name,email,password,role)
VALUES
('$teacher_name','$email','$password','teacher')");

$user_id=mysqli_insert_id($conn);

mysqli_query($conn,
"INSERT INTO teachers
(user_id,teacher_name,photo,subject,phone,email,password)
VALUES
('$user_id','$teacher_name','$photo','$subject','$phone','$email','$password')");

echo "<script>
alert('Teacher Added Successfully');
window.location='teachers.php';
</script>";

}

}

?>

<!DOCTYPE html>

<html>
<head>

<title>Add Teacher</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
padding:20px;
}

.box{
background:white;
padding:25px;
max-width:600px;
margin:auto;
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

.back{
display:inline-block;
margin-bottom:15px;
padding:10px 15px;
background:#2563eb;
color:white;
text-decoration:none;
border-radius:5px;
}

</style>

</head>

<body>

<a href="dashboard.php" class="back">
⬅ Back Dashboard
</a>

<div class="box">

<h2>👨‍🏫 Add Teacher</h2>

<form method="POST" enctype="multipart/form-data">

<input
type="text"
name="teacher_name"
placeholder="Teacher Name"
required>

<input
type="file"
name="photo">

<input
type="text"
name="subject"
placeholder="Subject"
required>

<input
type="text"
name="phone"
placeholder="Phone Number"
required>

<input
type="email"
name="email"
placeholder="Email"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<button name="save">
Add Teacher
</button>

</form>

</div>

</body>
</html>
