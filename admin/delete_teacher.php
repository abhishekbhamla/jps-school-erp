<?php

include("../includes/config.php");

if($_SESSION['role']!="admin"){
header("Location: ../login.php");
exit();
}

if(!isset($_GET['id'])){
header("Location: teachers.php");
exit();
}

$id=$_GET['id'];

$teacher=mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM teachers WHERE id='$id'"
));

if($teacher){

mysqli_query(
$conn,
"DELETE FROM users
WHERE id='".$teacher['user_id']."'"
);

mysqli_query(
$conn,
"DELETE FROM teachers
WHERE id='$id'"
);

}

header("Location: teachers.php");
exit();

?>
