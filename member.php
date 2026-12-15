<?php
require_once('connect.php');
$sql = "SELECT * FROM student";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายชื่อผู้สมัครเรียนล่าสุด</title>
</head>
<body>
<?php
include("nabar.php");
?>
<div class="container">
    <center>
        <br><br>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th colspan="6">รายชื่อผู้สมัครเรียนล่าสุด</th>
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
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </center>
</div>
</body>
</html>