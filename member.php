<?php
require_once('connect.php');
$sql = "SELECT * FROM student ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายชื่อผู้สมัครเรียนล่าสุด</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php
include("nabar.php");
?>
<div class="container">
    <div style="display: flex; justify-content: flex-end; margin-bottom: 1rem;">
        <a href="form.php" class="btn">+ เพิ่มผู้สมัครเรียน</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th colspan="7">รายชื่อผู้สมัครเรียนล่าสุด</th>
                </tr>
            </thead>
            <thead>
                <tr>
                    <th>เลขประจำตัวประชาชน</th>
                    <th>คำนำหน้า</th>
                    <th>ชื่อ-นามสกุล</th>
                    <th>ระดับชั้น</th>
                    <th>สาขาวิชา</th>
                    <th>วันที่สมัคร</th>
                    <th style="text-align: center;">จัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($row = mysqli_fetch_assoc($result)) {
                ?>
                <tr>
                    <td><?php echo $row['citizen_id']; ?></td>
                    <td><?php echo $row['std_title']; ?></td>
                    <td><?php echo $row['std_fullname']; ?></td>
                    <td><?php echo $row['std_level']; ?></td>
                    <td><?php echo $row['std_major']; ?></td>
                    <td><?php echo $row['std_date']; ?></td>
                    <td style="text-align: center; white-space: nowrap;">
                        <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn-edit">แก้ไข</a>
                        <a href="delete.php?id=<?php echo $row['id']; ?>"
                           class="btn-danger"
                           onclick="return confirm('คุณต้องการลบข้อมูลของ <?php echo $row['std_fullname']; ?> ใช่หรือไม่?');">
                           ลบ
                        </a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>