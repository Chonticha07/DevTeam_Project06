<?php 
include 'nabar.php'; 
$conn->query("DELETE FROM student WHERE id=$_GET[id]"); 
header("location:member.php"); 
?> 