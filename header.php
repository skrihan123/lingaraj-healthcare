<?php
if (!isset($page_title)) {
    $page_title = 'Lingaraj Health Care - Ayurvedic & Panchakarma Naturopathy Therapy';
}
if (!isset($active_page)) {
    $active_page = '';
}
if (!isset($header_class)) {
    $header_class = '';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="keywords" content="Lingaraj Health Care, Panchakarma, Naturopathy, Ayurvedic treatments, Joint Pain, Spinal Problem, Skin Problem, Gynic Problem, Holistic Clinic">
    <meta name="description" content="Panchakarma Naturopathy Therapy at Lingaraj Health Care. Natural Healing. Holistic Care. Better Health for a Better Life.">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="icon" type="image/png" href="logo/Lingaraj Health Care  Logo.png">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/animate.css">
    <link rel="stylesheet" type="text/css" href="css/all.min.css">
    <link rel="stylesheet" type="text/css" href="css/fontello.css">
    <link rel="stylesheet" type="text/css" href="css/flaticon.css">
    <link rel="stylesheet" type="text/css" href="css/themify-icons.css">
    <link rel="stylesheet" type="text/css" href="css/font-awesome.css">
    <link rel="stylesheet" type="text/css" href="css/aos.css">
    <link rel="stylesheet" type="text/css" href="css/slick.css">
    <link rel="stylesheet" type="text/css" href="css/prettyPhoto.css">
    <link rel="stylesheet" type="text/css" href="css/shortcodes.css">
    <link rel="stylesheet" type="text/css" href="css/main.css">
    <link rel="stylesheet" type="text/css" href="css/megamenu.css">
    <link rel="stylesheet" type="text/css" href="css/responsive.css">
</head>

<body>
    <div class="page">
        <?php if ($active_page === 'home') {
            echo '<div class="main-box">';
        } ?>
        <header id="masthead" class="header prt-header-style-01">
            <div class="top_bar prt-topbar-wrapper clearfix">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="top_bar_contact_item text-center">
                                <span class="top_bar_icon"><i class="flaticon flaticon-alert"></i></span>
                                Panchakarma Naturopathy Therapy - Natural Healing. Holistic Care. Better Health for a Better Life. <a href="about.php">View more</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="site-header-menu" class="site-header-menu <?php echo htmlspecialchars($header_class); ?>">
                <div class="site-header-menu-inner prt-stickable-header">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="site-navigation d-flex align-items-center">
                                        <div class="site-branding">
                                            <h1><a class="home-link" href="index.php" title="Lingaraj Health Care" rel="home">
                                                    <img id="logo-img" height="59" width="200" class="img-fluid auto_size" src="logo/Lingaraj Health Care  Logo.png" alt="Lingaraj Health Care">
                                                </a></h1>
                                        </div>
                                        <div class="menu-link">
                                            <div class="btn-show-menu-mobile menubar menubar--squeeze">
                                                <span class="menubar-box">
                                                    <span class="menubar-inner"></span>
                                                </span>
                                            </div>
                                            <nav class="main-menu menu-mobile" id="menu">
                                                <ul class="menu">
                                                    <li class="mega-menu-item <?php echo ($active_page === 'home') ? 'active' : ''; ?>">
                                                        <a href="index.php">Home</a>
                                                    </li>
                                                    <li class="mega-menu-item <?php echo ($active_page === 'about') ? 'active' : ''; ?>"><a href="about.php">About us</a></li>
                                                    <li class="mega-menu-item <?php echo ($active_page === 'services') ? 'active' : ''; ?>">
                                                        <a href="#" class="mega-menu-link services-dropdown-link">Services <i class="fa fa-chevron-down services-dropdown-icon" aria-hidden="true"></i></a>
                                                        <ul class="mega-submenu">
                                                            <li><a href="vamana-karma.php">Vamana Karma (Therapeutic Emesis)</a></li>
                                                            <li><a href="virechana-karma.php">Virechana Karma (Therapeutic Purgation)</a></li>
                                                            <li><a href="basti-karma.php">Basti Karma (Medicated Enema)</a></li>
                                                            <li><a href="nasya-karma.php">Nasya Karma (Nasal Therapy)</a></li>
                                                            <li><a href="raktamokshana.php">Raktamokshana (Bloodletting Therapy)</a></li>
                                                        </ul>
                                                    </li>
                                                    <li class="mega-menu-item <?php echo ($active_page === 'services') ? 'active' : ''; ?>">
                                                        <a href="services.php" class="mega-menu-link services-dropdown-link">Our Treatment <i class="fa fa-chevron-down services-dropdown-icon" aria-hidden="true"></i></a>
                                                        <ul class="mega-submenu">
                                                            <li><a href="joint-pain.php">Joint Pain</a></li>
                                                            <li><a href="spinal-problem.php">Spinal Problem</a></li>
                                                            <li><a href="skin-problem.php">Skin Problem</a></li>
                                                            <li><a href="sexual-gynic-problem.php">Sexual & Gynic Problem</a></li>
                                                            <li><a href="diabetes-piles.php">Diabetes & Piles</a></li>
                                                        </ul>
                                                    </li>
                                                    <!-- <li class="mega-menu-item <?php //echo ($active_page === 'team') ? 'active' : ''; 
                                                                                    ?>"><a href="team.php">Team</a></li> -->
                                                    <!-- <li class="mega-menu-item <?php //echo ($active_page === 'blog') ? 'active' : ''; 
                                                                                    ?>"><a href="blog.php">Blog</a></li> -->
                                                    <li class="mega-menu-item <?php echo ($active_page === 'contact') ? 'active' : ''; ?>"><a href="contact.php">Contact us</a></li>
                                                </ul>
                                            </nav>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <div class="header_extra d-flex align-items-center">
                                            <div class="contact_item-link">
                                                <span><a href="mailto:lingarajhealthcare@gmail.com">lingarajhealthcare@gmail.com</a></span>
                                            </div>
                                            <div class="contact_item with-icon">
                                                <span><i class="icon-whatsapp"></i> <a href="tel:+919556495508">+91 95564 95508</a></span>
                                            </div>
                                            <ul class="social-icons">
                                                <li><a href="#" rel="noopener" aria-label="facebook"><i class="fontello icon-facebook"></i></a></li>
                                                <li><a href="#" rel="noopener" aria-label="twitter"><i class="fontello icon-twitter"></i></a></li>
                                                <li><a href="#" rel="noopener" aria-label="linkedin"><i class="icon-linkedin"></i></a></li>
                                                <li><a href="#" rel="noopener" aria-label="youtube"><i class="fa fa-youtube"></i></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>