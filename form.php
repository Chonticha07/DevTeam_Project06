<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ฟอร์มสมัครเข้าเรียน</title>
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

        .btn {
            width: 100%;
            margin-top: 26px;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(120deg, #0369a1, #0ea5e9);
            color: white;
            font-size: 16.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 6px 18px rgba(2, 132, 199, 0.28);
        }

        .btn:hover {
            background: linear-gradient(120deg, #0c4a6e, #0284c7);
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(2, 132, 199, 0.35);
        }

        .note {
            margin-top: 16px;
            text-align: center;
            font-size: 13px;
            color: #64748b;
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
        }
    </style>
</head>
<body>
    <?php include("nabar.php"); ?>

    <div class="form-wrapper">
        <form action="save.php" method="post" class="main-form">
            <h1>ฟอร์มสมัครเข้าเรียน</h1>
            <p class="form-subtitle">กรุณากรอกข้อมูลให้ถูกต้องและครบถ้วน</p>

            <fieldset>
                <div class="form-group">
                    <label>เลขประจำตัวประชาชน (13 หลัก)</label>
                    <input type="text" name="idcard"
                        maxlength="13" pattern="[0-9]{13}"
                        inputmode="numeric" placeholder="กรอกเลข 13 หลัก" required>
                </div>

                <div class="form-row">
                    <div class="form-group small">
                        <label>คำนำหน้า</label>
                        <select name="prefix" required>
                            <option value="">เลือก</option>
                            <option value="นาย">นาย</option>
                            <option value="นาง">นาง</option>
                            <option value="นางสาว">นางสาว</option>
                        </select>
                    </div>

                    <div class="form-group large">
                        <label>ชื่อ - นามสกุล</label>
                        <input type="text" name="fullname" placeholder="กรอกชื่อและนามสกุล" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>ระดับการศึกษาที่ต้องการสมัคร</label>
                    <select name="education" required>
                        <option value="">-- เลือก --</option>
                        <option value="ปวช.">ปวช.</option>
                        <option value="ปวส.">ปวส.</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>สาขาวิชาที่สมัคร</label>
                    <select name="major" required>
                        <option value="">-- เลือก --</option>
                        <option value="เทคโนโลยีธุรกิจดิจิทัล">เทคโนโลยีธุรกิจดิจิทัล</option>
                        <option value="การบัญชี">การบัญชี</option>
                        <option value="คอมพิวเตอร์สารสนเทศ">คอมพิวเตอร์สารสนเทศ</option>
                        <option value="การตลาด">การตลาด</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>วันที่สมัคร</label>
                    <input type="datetime-local"
                        name="apply_date"
                        value="2026-12-17T11:31" required>
                </div>
            </fieldset>

            <button type="submit" class="btn">บันทึกข้อมูลการสมัคร</button>

            <div class="note">
                * กรุณาตรวจสอบข้อมูลให้ครบถ้วนก่อนกดบันทึก
            </div>
        </form>
    </div>
</body>
</html>