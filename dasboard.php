<?php
require_once('connect.php');

// 1. นับจำนวนผู้สมัครทั้งหมด (ไม่นับแถวว่าง)
$sql_total = "SELECT COUNT(*) AS total FROM student WHERE std_fullname != ''";
$res_total = mysqli_query($conn, $sql_total);
$row_total = mysqli_fetch_assoc($res_total);
$total_count = $row_total['total'] ?? 0;

// 2. นับจำนวนระดับ ปวช.
$sql_vc = "SELECT COUNT(*) AS total_vc FROM student WHERE std_level = 'ปวช.' AND std_fullname != ''";
$res_vc = mysqli_query($conn, $sql_vc);
$row_vc = mysqli_fetch_assoc($res_vc);
$vc_count = $row_vc['total_vc'] ?? 0;

// 3. นับจำนวนระดับ ปวส.
$sql_vs = "SELECT COUNT(*) AS total_vs FROM student WHERE std_level = 'ปวส.' AND std_fullname != ''";
$res_vs = mysqli_query($conn, $sql_vs);
$row_vs = mysqli_fetch_assoc($res_vs);
$vs_count = $row_vs['total_vs'] ?? 0;

// 4. ดึงวันที่สมัครล่าสุด
$sql_date = "SELECT MAX(std_date) AS latest_date FROM student WHERE std_fullname != ''";
$res_date = mysqli_query($conn, $sql_date);
$row_date = mysqli_fetch_assoc($res_date);
$latest_date = $row_date['latest_date'] ? date('d-m-Y H:i น.', strtotime($row_date['latest_date'])) : 'ยังไม่มีข้อมูล';
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบสรุปสถิติการสมัครเรียน</title>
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
            color: #1e3a5f;
            min-height: 100vh;
            padding-bottom: 50px;
        }

        .page-container {
            max-width: 1100px;
            margin: 35px auto;
            background: rgba(255, 255, 255, 0.95);
            padding: 40px 35px;
            border-radius: 24px;
            box-shadow: 0 12px 35px rgba(2, 132, 199, 0.12);
            border: 1px solid rgba(186, 230, 253, 0.8);
            width: 92%;
        }

        .header-section {
            text-align: center;
            margin-bottom: 35px;
        }

        h2 {
            color: #0369a1;
            font-size: 30px;
            font-weight: 700;
            margin-bottom: 10px;
            letter-spacing: -0.3px;
        }

        .date {
            display: inline-block;
            background: #e0f2fe;
            color: #0284c7;
            font-size: 14px;
            font-weight: 500;
            padding: 6px 18px;
            border-radius: 50px;
        }

        /* กล่องสถิติ */
        .stats {
            display: flex;
            justify-content: center;
            gap: 24px;
        }

        .stat-card {
            flex: 1;
            min-width: 0;
            padding: 32px 24px;
            text-align: center;
            border-radius: 20px;
            background: #ffffff;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(2, 132, 199, 0.08);
            border: 1px solid #e0f2fe;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 14px 30px rgba(2, 132, 199, 0.18);
        }

        .stat-card h4 {
            font-size: 16px;
            font-weight: 500;
            margin-bottom: 14px;
            color: #475569;
        }

        .stat-card h1 {
            font-size: 56px;
            font-weight: 700;
            line-height: 1.1;
            margin-bottom: 8px;
        }

        .stat-card p {
            font-size: 15px;
            color: #64748b;
            font-weight: 400;
        }

        /* โทนสีฟ้าแยกตามการ์ด */
        .card-total {
            border-top: 6px solid #0284c7;
            background: linear-gradient(180deg, #f0f9ff 0%, #ffffff 45%);
        }
        .card-total h1 {
            color: #0284c7;
        }

        .card-vc {
            border-top: 6px solid #2563eb;
            background: linear-gradient(180deg, #eff6ff 0%, #ffffff 45%);
        }
        .card-vc h1 {
            color: #2563eb;
        }

        .card-vs {
            border-top: 6px solid #0ea5e9;
            background: linear-gradient(180deg, #f0f9ff 0%, #ffffff 45%);
        }
        .card-vs h1 {
            color: #0369a1;
        }

        /* หัวข้อรายชื่อ */
        .list-title {
            max-width: 1100px;
            width: 92%;
            margin: 30px auto 20px;
            padding: 18px 28px;
            background: linear-gradient(120deg, #0369a1, #0ea5e9, #38bdf8);
            color: white;
            border-radius: 16px;
            font-size: 20px;
            font-weight: 600;
            box-shadow: 0 8px 20px rgba(2, 132, 199, 0.22);
            display: flex;
            align-items: center;
            justify-content: space-between;
            text-decoration: none;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .list-title:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(2, 132, 199, 0.3);
            color: white;
        }

        @media (max-width: 768px) {
            .page-container {
                padding: 25px 18px;
                margin: 20px auto;
            }
            h2 {
                font-size: 24px;
            }
            .stats {
                flex-direction: column;
                gap: 16px;
            }
            .list-title {
                font-size: 18px;
                padding: 15px 20px;
            }
        }
    </style>
</head>
<body>
    <?php include("nabar.php"); ?>

    <div class="page-container">
        <div class="header-section">
            <h2>ระบบสรุปสถิติการสมัครเรียน</h2>
            <span class="date">ข้อมูลอัปเดตล่าสุด: <?php echo $latest_date; ?></span>
        </div>

        <div class="stats">
            <div class="stat-card card-total">
                <h4>จำนวนผู้สมัครทั้งหมด</h4>
                <h1><?php echo $total_count; ?></h1>
                <p>คน</p>
            </div>

            <div class="stat-card card-vc">
                <h4>ระดับ ปวช.</h4>
                <h1><?php echo $vc_count; ?></h1>
                <p>คน</p>
            </div>

            <div class="stat-card card-vs">
                <h4>ระดับ ปวส.</h4>
                <h1><?php echo $vs_count; ?></h1>
                <p>คน</p>
            </div>
        </div>
    </div>

    <a href="member.php" class="list-title">
        <span>รายชื่อผู้สมัคร</span>
        <span style="font-size: 15px; font-weight: 400;">ดูทั้งหมด →</span>
    </a>
</body>
</html>