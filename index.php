<?php
    ob_start(); 
    session_start();
    require_once "config.php";
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="assets/img/logo huda2.png">
    <title>Rental Mobil Huda</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <script src="assets/js/jquery.min.js"></script>
    <!-- Optional, Add fancyBox for media, buttons, thumbs -->
    <link rel="stylesheet" href="assets/fancybox/source/jquery.fancybox.css" type="text/css" media="screen" />
    <link rel="stylesheet" href="assets/fancybox/source/helpers/jquery.fancybox-buttons.css" type="text/css" media="screen" />
    <link rel="stylesheet" href="assets/fancybox/source/helpers/jquery.fancybox-thumbs.css" type="text/css" media="screen" />
    <script type="text/javascript" src="assets/fancybox/source/jquery.fancybox.pack.js"></script>
    <script type="text/javascript" src="assets/fancybox/source/helpers/jquery.fancybox-buttons.js"></script>
    <script type="text/javascript" src="assets/fancybox/source/helpers/jquery.fancybox-media.js"></script>
    <script type="text/javascript" src="assets/fancybox/source/helpers/jquery.fancybox-thumbs.js"></script><!-- Optional, Add mousewheel effect -->
    <script type="text/javascript" src="assets/fancybox/lib/jquery.mousewheel-3.0.6.pack.js"></script>
    <style>
       body {
            margin-top: 70px;
            background-color: #F1F3FF;
        }

        .navbar-default {
            background-color: white;
            border: none;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            min-height: 90px;
            padding-top: 15px;
        }

        .navbar-brand {
            padding: 10px 15px;
            height: 60px;
            display: flex;
            align-items: center;
        }
        .navbar-nav > li > a {
            font-size: 18px;
            font-weight: bold;
            padding: 15px 20px;
        }

        .brand-logo {
            height: 80px;
            width: auto;
            max-width: 100%;
        }

        .btn-nav {
            margin: 0 5px;
            transition: all 0.3s ease;
        }

        .btn-nav:hover {
            color: #2196F3 !important;
            background-color: #f5f5f5 !important;
        }


        .login-btn {
            background-color: #2196F3;
            color: white !important;
            padding: 8px 15px;
            border-radius: 5px;
            font-size: 16px;
        }

        .login-btn:hover {
            background-color: #1976D2 !important;
            color: white !important;
        }

        @media (max-width: 767px) {
            .login-btn {
                margin: 10px 0;
            }
            
            .navbar-nav {
                margin: 0 -15px;
            }

            .banner {
                text-align: center;
                padding: 40px 0;
            }

            .banner h1 {
                font-size: 28px;
            }

            .banner .lead {
                font-size: 14px;
            }
        }

        .banner {
            background-color: #F1F3FF;
            padding: 60px 0;
            margin-top: -20px;
            overflow: hidden;
        }

        .banner h1 {
            font-size: 36px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #000;
        }

        .banner .lead {
            font-size: 16px;
            color: #333;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .banner .btn-success {
            padding: 10px 24px;
            font-size: 16px;
            background-color: #2196F3;
            border: none;
            font-weight: bold;
        }

        .banner .btn-success:hover {
            background-color:rgb(45, 128, 196) !important;
        }
        

        .banner .car-img {
            max-width: 100%;
            height: auto;
            margin-top: 20px;
        }
        html {
            scroll-behavior: smooth;
        }
        

    </style>
</head>
<body>
    <div class="container">
        <!-- Navbar Section -->
        <nav class="navbar navbar-default navbar-fixed-top">
            <div class="container">
                <!-- Brand and toggle -->
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#main-nav">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <a class="navbar-brand" href="?page=home">
                        <img src="assets/img/logo huda.png" alt="Logo" class="brand-logo">
                    </a>
                </div>

                <!-- Nav links -->
                <div class="collapse navbar-collapse" id="main-nav">
                    <ul class="nav navbar-nav navbar-right">
                        <li><a href="?page=home" class="btn-nav">Beranda <span class="sr-only">(current)</span></a></li>
                        <?php if (isset($_SESSION["pelanggan"])): ?>
                            <li><a href="?page=profil" class="btn-nav">Profil</a></li>
                            <li><a href="logout.php" class="btn-nav">Logout</a></li>
                            <li><a href="#" class="btn-nav">|</a></li>
                            <li><a href="#" style="font-weight: bold; color: red;"><?= ucfirst($_SESSION["pelanggan"]["username"]) ?></a></li>
                        <?php else: ?>
                            <li><a href="?page=daftar" class="btn-nav">Daftar</a></li>
                            <li><a href="login.php" class="btn-nav login-btn">Login</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
        
        <div id="list-car" class="row">
            <div class="col-md-12">
              <?php include page($_PAGE); ?>
            </div>
        </div>
    </div>
    <script src="assets/js/bootstrap.min.js"></script>
</body>
<footer class="text-center" style="background-color: white; padding: 20px; margin-top: 50px; box-shadow: 0 -2px 5px rgba(0,0,0,0.1);">
    <p>&copy; <?php echo date("Y"); ?> Rental Mobil Huda. All Rights Reserved.</p>
</footer>

</html>
