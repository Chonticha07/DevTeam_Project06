<html>
    <head>
        <meta charset="UTF-8">
+
<link rel="stylesheet" href="style.css">
    </head>
<body>
    <div class="nabar.php">
<form action="save.php" method="post" class="main-form">
<h1>ฟอร์มสมัครเข้าเรียน</h1> 
<fieldset>
    <div class="form-group">
        <Label for="fulIname"> เลขประจำตัวประชาชน(13หลัก): </label>
        <input type="text"  name="idcard" maxlength="13" required>
    </div class="form-group">

       <div class="form-row">
    <div class="form-group small">
        <label>คำนำหน้า</label>
        <select name="prefix" required>
            <option value="">เลือก</option>
            <option>นาย</option>
            <option>นาง</option>
            <option>นางสาว</option>
        </select>
    </div>

    <div class="form-group large">
        <label>ชื่อ - นามสกุล</label>
        <input type="text" name="fullname" required>
    </div>
</div>

         <div class="form-group">
        <Label for="province"> ระดับการศึกษาที่ต้องการสมัคร </label>
        <select name="education">
            <option value="">-- เลือก--</option>
            <option value="">ปวช.</option>
            <option value="">ปวส.</option> 
            </select>
    </div class="form-group">
 <div class="form-group">
        <Label for="province"> สาขาวิชาที่สมัคร </label>
        <select  name="major">
            <option value="">-- เลือก--</option>
            <option value="">เทคโนโลยีธุรกิจดิจิทัล</option>
            <option value="">การบัญชี</option> 
            <option value="">คอมพิวเตอร์สารสนเทศ</option> 
             <option value="">การตลาด</option> 
        </select>
          </div class="form-group">
          
    <div class="form-group ">
        <label>วันที่สมัคร</label>
       <input type="datetime-local" class="big-input" name="apply_date" value="2025-12-21T11:31">

    </div>
</fieldset>
<center>
    <input type="submit"  value="บันทึกข้อมูลการสมัคร (Submit)" class="btn">
    </center>
    <div class="note">
        * กรุณาตรวจสอบข้อมูลให้ครบถ้วนก่อนกดบันทึก
    </div>
</form>
</body>
</html>