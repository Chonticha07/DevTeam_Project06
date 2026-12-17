<?php
// เช็กชื่อไฟล์หน้าปัจจุบัน เพื่อให้ปุ่มเมนูขึ้นแถบสีขาว (active) อัตโนมัติ
$current_page = basename($_SERVER['PHP_SELF']);
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    /* Reset เฉพาะในแถบเมนู ป้องกัน CSS ชนกับหน้าอื่น */
    .top-navbar {
        width: 100%;
        background: linear-gradient(120deg, #0369a1 0%, #0284c7 50%, #0ea5e9 100%);
        box-shadow: 0 4px 20px rgba(3, 105, 161, 0.25);
        font-family: 'Prompt', sans-serif;
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    .top-navbar-inner {
        max-width: 1200px;
        margin: 0 auto;
        padding: 14px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
    }

    /* ฝั่งซ้าย: โลโก้และชื่อระบบ */
    .top-navbar-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #ffffff !important;
        text-decoration: none !important;
        font-size: 22px;
        font-weight: 700;
        letter-spacing: 0.3px;
        white-space: nowrap;
    }

    .top-navbar-brand .brand-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.2);
        border: 1.5px solid rgba(255, 255, 255, 0.45);
        border-radius: 12px;
        font-size: 18px;
        color: #ffffff;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    /* ฝั่งขวา: ลิงก์เมนู */
    .top-navbar-menu {
        display: flex;
        align-items: center;
        gap: 10px;
        list-style: none !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .top-navbar-menu li {
        list-style: none !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .top-navbar-link {
        display: inline-block;
        padding: 9px 20px;
        border-radius: 50px;
        color: #ffffff !important;
        text-decoration: none !important;
        font-size: 15.5px;
        font-weight: 500;
        transition: all 0.25s ease;
        white-space: nowrap;
    }

    .top-navbar-link:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-1px);
    }

    /* ปุ่มหน้าปัจจุบัน (Active) */
    .top-navbar-link.active {
        background: #ffffff;
        color: #0369a1 !important;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
    }

    /* รองรับหน้าจอมือถือ */
    @media (max-width: 768px) {
        .top-navbar-inner {
            flex-direction: column;
            justify-content: center;
            padding: 14px 16px;
        }

        .top-navbar-menu {
            width: 100%;
            justify-content: center;
            flex-wrap: wrap;
        }

        .top-navbar-link {
            padding: 8px 16px;
            font-size: 14.5px;
        }
    }
</style>

<nav class="top-navbar">
    <div class="top-navbar-inner">
        <!-- ฝั่งซ้าย: ชื่อระบบ -->
        <a href="dasboard.php" class="top-navbar-brand">
            <span class="brand-badge">✦</span>
            <span>ระบบสมัครเรียน</span>
        </a>

        <!-- ฝั่งขวา: เมนูลิงก์ -->
        <ul class="top-navbar-menu">
            <li>
                <a href="form.php" class="top-navbar-link <?php echo ($current_page == 'form.php') ? 'active' : ''; ?>">
                    สมัครเข้าเรียน
                </a>
            </li>
            <li>
                <a href="member.php" class="top-navbar-link <?php echo ($current_page == 'member.php' || $current_page == 'edit.php') ? 'active' : ''; ?>">
                    รายชื่อ
                </a>
            </li>
            <li>
                <a href="dasboard.php" class="top-navbar-link <?php echo ($current_page == 'dasboard.php') ? 'active' : ''; ?>">
                    สถิติ
                </a>
            </li>
        </ul>
    </div>
</nav>