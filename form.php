
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ฟอร์มสมัครเข้าเรียน</title>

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
            padding: 40px 15px;
            color: #1e3a5f;
        }

        /* กล่องฟอร์ม */
        .main-form {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(2, 132, 199, 0.13);
        }

        /* หัวข้อ */
        .main-form h1 {
            text-align: center;
            color: #0369a1;
            font-size: 28px;
            margin-bottom: 30px;
        }

        fieldset {
            border: 1px solid #bae6fd;
            border-radius: 15px;
            padding: 25px;
        }

        /* กลุ่มข้อมูล */
        .form-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 22px;
            flex: 1;
        }

        .form-group label {
            font-size: 15px;
            font-weight: bold;
            color: #334155;
            margin-bottom: 9px;
        }

        /* ช่องกรอกข้อมูล */
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 15px;
            outline: none;
            background: #f8fcff;
            transition: 0.3s;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #0ea5e9;
            background: white;
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.15);
        }

        /* แถวชื่อ */
        .form-row {
            display: flex;
            gap: 15px;
        }

        .form-group.small {
            flex: 0.7;
        }

        .form-group.large {
            flex: 2;
        }

        /* ปุ่มบันทึก */
        .btn {
            width: 100%;
            margin-top: 25px;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(120deg, #0284c7, #38bdf8);
            color: white;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:hover {
            background: linear-gradient(120deg, #0369a1, #0284c7);
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(2, 132, 199, 0.25);
        }

        /* หมายเหตุ */
        .note {
            margin-top: 18px;
            text-align: center;
            font-size: 13px;
            color: #64748b;
        }

        /* มือถือ */
        @media (max-width: 600px) {
            .main-form {
                padding: 20px;
            }

            .main-form h1 {
                font-size: 22px;
            }

            fieldset {
                padding: 15px;
            }

            .form-row {
                flex-direction: column;
                gap: 0;
            }
        }
    </style>
</head>

<body>

    <form action="save.php" method="post" class="main-form">

        <h1>ฟอร์มสมัครเข้าเรียน</h1>

        <fieldset>

            <div class="form-group">
                <label>เลขประจำตัวประชาชน (13 หลัก)</label>
                <input type="text" name="idcard"
                    maxlength="13" pattern="[0-9]{13}"
                    inputmode="numeric" required>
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
                    <input type="text" name="fullname" required>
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

        <button type="submit" class="btn">
            บันทึกข้อมูลการสมัคร
        </button>

        <div class="note">
            * กรุณาตรวจสอบข้อมูลให้ครบถ้วนก่อนกดบันทึก
        </div>

    </form>

</body>
</html>
