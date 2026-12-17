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
    <title>แก้ไขข้อมูลผู้สมัครเรียน</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Prompt', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #e0f2fe 0%, #f0f9ff 50%, #dbeafe 100%);
            min-height: 100vh;
            color: #1e3a5f;
            padding-bottom: 50px;
        }

        .form-wrapper {
            padding: 35px 15px 0;
        }

        .main-form {
            max-width: 720px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.96);
            padding: 40px 38px;
            border-radius: 24px;
            box-shadow: 0 12px 35px rgba(2, 132, 199, 0.14);
            border-top: 6px solid #0284c7;
        }

        .main-form h1 {
            text-align: center;
            color: #0369a1;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .form-subtitle {
            text-align: center;
            color: #64748b;
            font-size: 14px;
            margin-bottom: 28px;
        }

        fieldset {
            border: 1px solid #bae6fd;
            border-radius: 16px;
            padding: 26px 24px;
            background: #f8fcff;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 20px;
            flex: 1;
        }

        .form-group:last-child {
            margin-bottom: 0;
        }

        .form-group label {
            font-size: 14.5px;
            font-weight: 600;
            color: #0c4a6e;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            font-size: 15px;
            color: #1e293b;
            outline: none;
            background: #ffffff;
            transition: all 0.25s ease;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #0284c7;
            box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.18);
        }

        .form-row {
            display: flex;
            gap: 15px;
        }

        .form-group.small {
            flex: 0.75;
        }

        .form-group.large {
            flex: 2;
        }

        /* กลุ่มปุ่มกด */
        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 26px;
        }

        .btn-save {
            flex: 2;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(120deg, #0369a1, #0ea5e9);
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 6px 18px rgba(2, 132, 199, 0.28);
        }

        .btn-save:hover {
            background: linear-gradient(120deg, #0c4a6e, #0284c7);
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(2, 132, 199, 0.35);
        }

        .btn-cancel {
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 14px;
            border-radius: 12px;
            background: #e2e8f0;
            color: #334155;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.25s ease;
        }

        .btn-cancel:hover {
            background: #cbd5e1;
            color: #0f172a;
            transform: translateY(-2px);
        }

        @media (max-width: 600px) {
            .main-form {
                padding: 25px 18px;
            }
            .main-form h1 {
                font-size: 23px;
            }
            fieldset {
                padding: 18px 15px;
            }
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            .button-group {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
<?php include("nabar.php"); ?>

<div class="form-wrapper">
    <form action="update.php" method="POST" class="main-form">
        <h1>แก้ไขข้อมูลผู้สมัครเรียน</h1>
        <p class="form-subtitle">ปรับปรุงข้อมูลให้ถูกต้องแล้วกดบันทึกการแก้ไข</p>

        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

        <fieldset>
            <div class="form-group">
                <label>เลขประจำตัวประชาชน (13 หลัก)</label>
                <input type="text" name="citizen_id" maxlength="13" pattern="[0-9]{13}" inputmode="numeric"
                       value="<?php echo htmlspecialchars($row['citizen_id']); ?>" required>
            </div>

            <div class="form-row">
                <div class="form-group small">
                    <label>คำนำหน้า</label>
                    <select name="std_title" required>
                        <option value="นาย" <?php if($row['std_title']=='นาย') echo 'selected'; ?>>นาย</option>
                        <option value="นาง" <?php if($row['std_title']=='นาง') echo 'selected'; ?>>นาง</option>
                        <option value="นางสาว" <?php if($row['std_title']=='นางสาว') echo 'selected'; ?>>นางสาว</option>
                    </select>
                </div>

                <div class="form-group large">
                    <label>ชื่อ - นามสกุล</label>
                    <input type="text" name="std_fullname"
                           value="<?php echo htmlspecialchars($row['std_fullname']); ?>" required>
                </div>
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
        </fieldset>

        <div class="button-group">
            <button type="submit" class="btn-save">บันทึกการแก้ไข</button>
            <a href="member.php" class="btn-cancel">ยกเลิก</a>
        </div>
    </form>
</div>
</body>
</html>