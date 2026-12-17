<?php
// 1. เรียกไฟล์เชื่อมต่อฐานข้อมูล
require_once 'connect.php';
if ($_SERVER["REQUEST_METHOD"]=="POST")
$citizen_id=$_POST['citizen_id'];
$std_title=$_POST['std_title'];
$std_fullname=$_POST['std_fullname'];
$std_level=$_POST['std_level'];
$std_major=$_POST['std_major'];
$std_date=$_POST['std_date'];
// 2. เรียกดูข้อมูลจากตารางที่ต้องการ 
$sql = "INSERT INTO  students(citizen_id, std_title, std_fullname, std_level, std_major, std_date) 
        VALUES ('".$_POST['citizen_id']."', 
        '".$_POST['std_title']."', 
        '".$_POST['std_fullname']."', 
        '".$_POST['std_level']."',
        '".$_POST['std_major']."',
        '".$_POST['std_date']."')";
$result = $conn->query($sql);
// 2. เรียกดูข้อมูลจากตารางที่ต้องการ 
$conn->close();
header('location:member.php')
?>