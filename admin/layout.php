<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'My Website' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            height: 100%;
        }

        body {
            font-family: 'Manrope', sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .navbar {
            background: purple;
            color: #fff;
            padding: 15px 20px;
        }

        .wrapper {
            display: flex;
            flex: 1;
        }


        .sidebar {
            width: 200px;
            background:  #1E293B;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 15px;
            border-right: 1px solid #DBEAFE;
        }

        .sidebar a {
            display: block;
            margin-bottom: 10px;
            color:  #CBD5E1;
            text-decoration: none;
        }

        .content {
            flex: 1;
            padding: 20px;
        }


        .footer {
            background: purple;
            color: #fff;
            text-align: center;
            padding: 10px;
        }
    </style>
</head>

<body>
    <div class="navbar">MyWebsite</div>
    <div class="wrapper">
        <div class="sidebar">
            <div>
                <a href="buku.php">Buku</a>
                <a href="tambah.php">Tambah</a>
                <a href="peminjaman.php">Peminjaman</a>
            </div>
            <?php
            if ($_SESSION = ['role'] == 'admin') { ?>
                <a href="../logout.php" class="btn btn-danger">
                    Logout
                </a>
            <?php } else { ?>
                <a href="../logout.php" class="btn btn-danger">
                    Logout
                </a>
            <?php }
            ?>
        </div>
        <div class="content">
            <?= $content ?? '' ?>
        </div>
    </div>
    <div class="footer">&copy; <?= date('Y') ?> MyWebsite</div>    

    <script src="../bootstrap/js/bootstrap.min.js"></script>
</body>
</html>