<?php

$conn = mysqli_connect(
"localhost",
"root",
"",
"school_erp"
);

if(!$conn){
die("Database Connection Failed");
}

session_start();

?>