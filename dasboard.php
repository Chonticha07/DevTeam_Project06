
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ระบบสรุปสถิติการสมัครเรียน</title>

    <style>
        /* พื้นฐาน */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e0f2fe, #f0f9ff);
            color: #1e3a5f;
            min-height: 100vh;
            padding: 30px;
        }

        /* Container */
        .container {
            max-width: 1100px;
            margin: 30px auto;
            background: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(30, 136, 229, 0.12);
        }

        /* หัวข้อ */
        h2 {
            text-align: center;
            color: #0369a1;
            font-size: 28px;
            margin-bottom: 12px;
        }

        .date {
            text-align: center;
            color: #7b91a8;
            font-size: 14px;
            margin-bottom: 35px;
        }

        /* กล่องสถิติ */
        .stats {
            display: flex;
            justify-content: center;
            gap: 25px;
        }

        .stat-card {
            flex: 1;
            min-width: 0;
            padding: 30px 20px;
            text-align: center;
            border-radius: 18px;
            background: white;
            transition: 0.3s ease;
            box-shadow: 0 5px 18px rgba(0, 100, 180, 0.10);
            border: 1px solid #e0f2fe;
        }

        .stat-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 10px 25px rgba(0, 100, 180, 0.18);
        }

        .stat-card h4 {
            font-size: 17px;
            margin-bottom: 18px;
            color: #475569;
        }

        .stat-card h1 {
            font-size: 55px;
            margin-bottom: 5px;
        }

        .stat-card p {
            font-size: 16px;
            color: #64748b;
        }

        /* สีการ์ด */
        .green {
            border-top: 5px solid #0ea5e9;
        }

        .green h1 {
            color: #0284c7;
        }

        .blue {
            border-top: 5px solid #3b82f6;
        }

        .blue h1 {
            color: #2563eb;
        }

        .orange {
            border-top: 5px solid #38bdf8;
        }

        .orange h1 {
            color: #0284c7;
        }

        /* หัวข้อรายชื่อ */
        .list-title {
            max-width: 1100px;
            margin: 35px auto 20px;
            padding: 18px 25px;
            background: linear-gradient(120deg, #0284c7, #38bdf8);
            color: white;
            border-radius: 12px;
            font-size: 22px;
            box-shadow: 0 5px 15px rgba(2, 132, 199, 0.18);
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 12px;
            }

            .container {
                padding: 20px 15px;
            }

            h2 {
                font-size: 22px;
            }

            .stats {
                flex-direction: column;
                gap: 15px;
            }

            .stat-card {
                width: 100%;
            }

            .list-title {
                font-size: 19px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>ระบบสรุปสถิติการสมัครเรียน</h2>

        <p class="date">
            ข้อมูลอัปเดตล่าสุด: 17-12-26
        </p>

        <div class="stats">

            <div class="stat-card green">
                <h4>จำนวนผู้สมัครทั้งหมด</h4>
                <h1>29</h1>
                <p>คน</p>
            </div>

            <div class="stat-card blue">
                <h4>ระดับ ปวช.</h4>
                <h1>18</h1>
                <p>คน</p>
            </div>

            <div class="stat-card orange">
                <h4>ระดับ ปวส.</h4>
                <h1>8</h1>
                <p>คน</p>
            </div>

        </div>

    </div>

    <h3 class="list-title">รายชื่อผู้สมัคร</h3>

</body>
</html>
