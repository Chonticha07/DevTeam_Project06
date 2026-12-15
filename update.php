<?php
require_once('connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id           = intval($_POST['id']);
    $citizen_id   = mysqli_real_escape_string($conn, $_POST['citizen_id']);
    $std_title    = mysqli_real_escape_string($conn, $_POST['std_title']);
    $std_fullname = mysqli_real_escape_string($conn, $_POST['std_fullname']);
    $std_level    = mysqli_real_escape_string($conn, $_POST['std_level']);
    $std_major    = mysqli_real_escape_string($conn, $_POST['std_major']);

    $sql = "UPDATE student SET 
                citizen_id = '$citizen_id',
                std_title = '$std_title',
                std_fullname = '$std_fullname',
                std_level = '$std_level',
                std_major = '$std_major'
            WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        header("Location: member.php");
        exit();
    } else {
        echo "เกิดข้อผิดพลาดในการแก้ไขข้อมูล: " . mysqli_error($conn);
    }
} else {
    header("Location: member.php");
    exit();
}
?>