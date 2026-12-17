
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

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e0f2fe, #f0f9ff);
            min-height: 100vh;
            color: #1e3a5f;
            padding-bottom: 40px;
        }

        /* Container */
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(2, 132, 199, 0.10);
        }

        /* ปุ่มเพิ่มข้อมูล */
        .top-action {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 25px;
        }

        .btn {
            display: inline-block;
            padding: 12px 22px;
            background: linear-gradient(120deg, #0284c7, #38bdf8);
            color: white;
            text-decoration: none;
            border-radius: 9px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn:hover {
            background: #0369a1;
            transform: translateY(-2px);
        }

        /* ตาราง */
        .table-container {
            width: 100%;
            overflow-x: auto;
            border-radius: 12px;
            border: 1px solid #dbeafe;
        }

        table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
            background: white;
        }

        /* หัวตาราง */
        thead th {
            padding: 16px 12px;
            background: #e0f2fe;
            color: #0369a1;
            font-size: 15px;
            text-align: center;
            border-bottom: 1px solid #bae6fd;
        }

        thead:first-child th {
            background: linear-gradient(120deg, #0284c7, #38bdf8);
            color: white;
            font-size: 21px;
            padding: 20px;
        }

        /* ข้อมูล */
        tbody td {
            padding: 15px 12px;
            text-align: center;
            font-size: 14px;
            border-bottom: 1px solid #e2e8f0;
        }

        tbody tr {
            transition: 0.2s;
        }

        tbody tr:nth-child(even) {
            background: #f0f9ff;
        }

        tbody tr:hover {
            background: #dbeafe;
        }

        /* ปุ่มจัดการ */
        .btn-edit,
        .btn-danger {
            display: inline-block;
            padding: 8px 14px;
            text-decoration: none;
            color: white;
            border-radius: 7px;
            font-size: 13px;
            font-weight: bold;
            margin: 2px;
            transition: 0.2s;
        }

        .btn-edit {
            background: #0ea5e9;
        }

        .btn-edit:hover {
            background: #0369a1;
        }

        .btn-danger {
            background: #ef4444;
        }

        .btn-danger:hover {
            background: #b91c1c;
        }

        /* มือถือ */
        @media (max-width: 768px) {
            .container {
                margin: 20px 12px;
                padding: 15px;
            }

            .top-action {
                justify-content: center;
            }

            .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<?php include("nabar.php"); ?>

<div class="container">

    <div class="top-action">
        <a href="form.php" class="btn">+ เพิ่มผู้สมัครเรียน</a>
    </div>

    <div class="table-container">

        <table>
            <thead>
                <tr>
                    <th colspan="7">รายชื่อผู้สมัครเรียนล่าสุด</th>
                </tr>
                <tr>
                    <th>เลขประจำตัวประชาชน</th>
                    <th>คำนำหน้า</th>
                    <th>ชื่อ-นามสกุล</th>
                    <th>ระดับชั้น</th>
                    <th>สาขาวิชา</th>
                    <th>วันที่สมัคร</th>
                    <th>จัดการ</th>
                </tr>
            </thead>

            <tbody>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                <tr>
                    <td><?php echo htmlspecialchars($row['citizen_id']); ?></td>
                    <td><?php echo htmlspecialchars($row['std_title']); ?></td>
                    <td><?php echo htmlspecialchars($row['std_fullname']); ?></td>
                    <td><?php echo htmlspecialchars($row['std_level']); ?></td>
                    <td><?php echo htmlspecialchars($row['std_major']); ?></td>
                    <td><?php echo htmlspecialchars($row['std_date']); ?></td>

                    <td style="white-space: nowrap;">
                        <a href="edit.php?id=<?php echo $row['id']; ?>"
                           class="btn-edit">แก้ไข</a>

                        <a href="delete.php?id=<?php echo $row['id']; ?>"
                           class="btn-danger"
                           onclick="return confirm('คุณต้องการลบข้อมูลของ <?php echo htmlspecialchars($row['std_fullname'], ENT_QUOTES); ?> ใช่หรือไม่?');">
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
