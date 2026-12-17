<?php
require_once('connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // รับค่าให้ตรงกับ name="..." ใน form.php
    $citizen_id   = mysqli_real_escape_string($conn, $_POST['idcard'] ?? '');
    $std_title    = mysqli_real_escape_string($conn, $_POST['prefix'] ?? '');
    $std_fullname = mysqli_real_escape_string($conn, $_POST['fullname'] ?? '');
    $std_level    = mysqli_real_escape_string($conn, $_POST['education'] ?? '');
    $std_major    = mysqli_real_escape_string($conn, $_POST['major'] ?? '');
    $std_date     = mysqli_real_escape_string($conn, $_POST['apply_date'] ?? '');

    // บันทึกลงคอลัมน์ให้ตรงกับตาราง student
    $sql = "INSERT INTO student (citizen_id, std_title, std_fullname, std_level, std_major, std_date)
            VALUES ('$citizen_id', '$std_title', '$std_fullname', '$std_level', '$std_major', '$std_date')";

    if (mysqli_query($conn, $sql)) {
        header("Location: member.php");
        exit();
    } else {
        echo "เกิดข้อผิดพลาดในการบันทึกข้อมูล: " . mysqli_error($conn);
    }
} else {
    header("Location: form.php");
    exit();
}
?>