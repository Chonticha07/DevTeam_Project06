<?php
require_once('connect.php');

if (!isset($_GET['id'])) {
    header("Location: member.php");
    exit();
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM student WHERE id = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "ไม่พบข้อมูลผู้สมัคร";
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขข้อมูลผู้สมัคร</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include("nabar.php"); ?>

<div class="container">
    <form action="update.php" method="POST">
        <h2 style="text-align: center;">แก้ไขข้อมูลผู้สมัครเรียน</h2>

        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

        <div class="form-group">
            <label>เลขประจำตัวประชาชน</label>
            <input type="text" name="citizen_id" maxlength="13" value="<?php echo $row['citizen_id']; ?>" required>
        </div>

        <div class="form-group">
            <label>คำนำหน้า</label>
            <select name="std_title" required>
                <option value="นาย" <?php if($row['std_title']=='นาย') echo 'selected'; ?>>นาย</option>
                <option value="นางสาว" <?php if($row['std_title']=='นางสาว') echo 'selected'; ?>>นางสาว</option>
            </select>
        </div>

        <div class="form-group">
            <label>ชื่อ-นามสกุล</label>
            <input type="text" name="std_fullname" value="<?php echo $row['std_fullname']; ?>" required>
        </div>

        <div class="form-group">
            <label>ระดับชั้น</label>
            <select name="std_level" required>
                <option value="ปวช." <?php if($row['std_level']=='ปวช.') echo 'selected'; ?>>ปวช.</option>
                <option value="ปวส." <?php if($row['std_level']=='ปวส.') echo 'selected'; ?>>ปวส.</option>
            </select>
        </div>

        <div class="form-group">
            <label>สาขาวิชา</label>
            <select name="std_major" required>
                <option value="เทคโนโลยีสารสนเทศ" <?php if($row['std_major']=='เทคโนโลยีสารสนเทศ') echo 'selected'; ?>>เทคโนโลยีสารสนเทศ</option>
                <option value="คอมพิวเตอร์ธุรกิจ" <?php if($row['std_major']=='คอมพิวเตอร์ธุรกิจ') echo 'selected'; ?>>คอมพิวเตอร์ธุรกิจ</option>
                <option value="เทคโนโลยีธุรกิจดิจิทัล" <?php if($row['std_major']=='เทคโนโลยีธุรกิจดิจิทัล') echo 'selected'; ?>>เทคโนโลยีธุรกิจดิจิทัล</option>
                <option value="การบัญชี" <?php if($row['std_major']=='การบัญชี') echo 'selected'; ?>>การบัญชี</option>
                <option value="การตลาด" <?php if($row['std_major']=='การตลาด') echo 'selected'; ?>>การตลาด</option>
            </select>
        </div>

        <div style="text-align: center; margin-top: 1.5rem;">
            <button type="submit">บันทึกการแก้ไข</button>
            <a href="member.php" class="btn btn-secondary">ยกเลิก</a>
        </div>
    </form>
</div>
</body>
</html>