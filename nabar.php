
<!doctype html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Admission System</title>

    <link href="bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f0f9ff;
        }

        /* Navbar */
        .custom-navbar {
            background: linear-gradient(120deg, #0284c7, #38bdf8, #60a5fa);
            padding: 16px 0;
            box-shadow: 0 5px 20px rgba(2, 132, 199, 0.25);
        }

        /* Logo */
        .custom-navbar .navbar-brand {
            color: white;
            font-size: 23px;
            font-weight: bold;
            white-space: nowrap;
        }

        .brand-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
            margin-right: 8px;
        }

        /* Menu แนวนอน */
        .custom-navbar .navbar-nav {
            display: flex;
            flex-direction: row;
            align-items: center;
            gap: 10px;
        }

        .custom-navbar .nav-link {
            color: white;
            font-size: 16px;
            font-weight: 500;
            padding: 10px 20px !important;
            border-radius: 30px;
            transition: 0.3s ease;
            white-space: nowrap;
        }

        /* Hover */
        .custom-navbar .nav-link:hover {
            background: rgba(255,255,255,0.25);
            color: white;
            transform: translateY(-2px);
        }

        /* Active */
        .custom-navbar .nav-link.active {
            background: white;
            color: #0284c7;
            font-weight: bold;
        }

        /* ปุ่มเมนูมือถือ */
        .custom-navbar .navbar-toggler {
            border: 1px solid rgba(255,255,255,0.6);
        }

        .custom-navbar .navbar-toggler-icon {
            filter: brightness(0) invert(1);
        }

        .custom-navbar .navbar-toggler:focus {
            box-shadow: none;
        }

        /* Mobile */
        @media (max-width: 991px) {
            .custom-navbar .navbar-collapse {
                margin-top: 15px;
            }

            .custom-navbar .navbar-nav {
                flex-direction: column;
                align-items: stretch;
                gap: 5px;
            }

            .custom-navbar .nav-link {
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg custom-navbar">
        <div class="container">

            <a class="navbar-brand" href="#">
                <span class="brand-icon">✦</span>
                Admission System
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu"
                aria-controls="navbarMenu"
                aria-expanded="false"
                aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end"
                id="navbarMenu">

                <ul class="navbar-nav">

                    <li class="nav-item">
                        <a class="nav-link active" href="form.php">
                            สมัครเข้าเรียน
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="member.php">
                            รายชื่อ
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="dasboard.php">
                            สถิติ
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <script src="bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
