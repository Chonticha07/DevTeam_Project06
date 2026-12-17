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

        .container {
            max-width: 1200px;
            width: 94%;
            margin: 35px auto;
            padding: 32px;
            background: rgba(255, 255, 255, 0.96);
            border-radius: 24px;
            box-shadow: 0 12px 35px rgba(2, 132, 199, 0.12);
            border: 1px solid rgba(186, 230, 253, 0.8);
        }

        .top-action {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 22px;
        }

        .page-title {
            color: #0369a1;
            font-size: 22px;
            font-weight: 700;
        }

        .btn {
            display: inline-block;
            padding: 11px 22px;
            background: linear-gradient(120deg, #0369a1, #0ea5e9);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14.5px;
            transition: all 0.25s ease;
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.25);
        }

        .btn:hover {
            background: linear-gradient(120deg, #0c4a6e, #0284c7);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(2, 132, 199, 0.35);
        }

        /* ตาราง */
        .table-container {
            width: 100%;
            overflow-x: auto;
            border-radius: 16px;
            border: 1px solid #bae6fd;
            box-shadow: 0 4px 14px rgba(2, 132, 199, 0.06);
        }

        table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
            background: white;
        }

        thead tr:first-child th {
            background: linear-gradient(120deg, #0369a1, #0ea5e9, #38bdf8);
            color: white;
            font-size: 20px;
            font-weight: 600;
            padding: 18px;
            letter-spacing: 0.3px;
        }

        thead tr:nth-child(2) th {
            padding: 14px 12px;
            background: #e0f2fe;
            color: #0c4a6e;
            font-size: 14.5px;
            font-weight: 600;
            text-align: center;
            border-bottom: 2px solid #7dd3fc;
        }

        tbody td {
            padding: 14px 12px;
            text-align: center;
            font-size: 14px;
            color: #334155;
            border-bottom: 1px solid #e2e8f0;
        }

        tbody tr {
            transition: background-color 0.2s ease;
        }

        tbody tr:nth-child(even) {
            background: #f8fcff;
        }

        tbody tr:hover {
            background: #e0f2fe;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        /* ปุ่มจัดการ */
        .btn-edit,
        .btn-danger {
            display: inline-block;
            padding: 7px 14px;
            text-decoration: none;
            color: white;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            margin: 2px;
            transition: all 0.2s ease;
        }

        .btn-edit {
            background: #0ea5e9;
            box-shadow: 0 2px 6px rgba(14, 165, 233, 0.3);
        }

        .btn-edit:hover {
            background: #0284c7;
            transform: translateY(-1px);
        }

        .btn-danger {
            background: #ef4444;
            box-shadow: 0 2px 6px rgba(239, 68, 68, 0.25);
        }

        .btn-danger:hover {
            background: #dc2626;
            transform: translateY(-1px);
        }

        @media (max-width: 768px) {
            .container {
                margin: 20px auto;
                padding: 18px;
            }
            .top-action {
                flex-direction: column;
                align-items: stretch;
                text-align: center;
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
        <div class="page-title">จัดการข้อมูลผู้สมัครเรียน</div>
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
                        <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn-edit">แก้ไข</a>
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