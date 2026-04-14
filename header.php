<?php require_once('conn.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Bus Pass Face Recognition System</title>
  <meta content="" name="description">
  <meta content="" name="keywords">
  <link href="assets/img/logo.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400&display=swap" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  <style>
    *:not(.fa,i){
        font-family: 'Poppins', sans-serif !important;
    }
    a{
        text-decoration:none !important;
    }
  </style>
</head>
<body>
  <!-- ======= Top Bar ======= -->
  <section id="topbar" class="d-flex align-items-center">
    <div class="container d-flex justify-content-center justify-content-md-between">
      <div class="contact-info d-flex align-items-center">
			<i class="bi bi-building d-flex align-items-center">
				<span>SGOI COLLEGE OF ENGINEERING, BELHE</span>
			</i>
      </div>
    </div>
  </section>
  <!-- ======= Header ======= -->
  <header id="header" class="d-flex align-items-center">
    <div class="container d-flex align-items-center justify-content-between">
      <h1 class="logo"><a href="index.php">Bus Pass <span>Face Recognition System</span></a></h1>
      <!-- Uncomment below if you prefer to use an image logo -->
      <!-- <a href="index.php" class="logo"><img src="assets/img/logo.png" alt=""></a>-->
      <nav id="navbar" class="navbar">
        <ul>
          <li><a class="nav-link scrollto active" href="index.php">Home</a></li>
          <li><a class="nav-link scrollto" href="aboutus.php">About</a></li>
          <li><a class="nav-link scrollto" href="buspassapply.php">Bus Pass Apply</a></li>
          <li><a class="nav-link scrollto" href="contact.php">Contact</a></li>
          <?php if(!$_SESSION['studentiduser']){  ?>
				<li><a class="nav-link scrollto" href="login.php">Login</a></li>
          <?php }  
                if($_SESSION['studentiduser']){ 
                    if($_SESSION['roleid']=='2'){  ?>
				        <li><a class="nav-link scrollto" href="attendance.php">Attendance</a></li>
				    <?php } ?>
		        <li><a class="nav-link scrollto" href="passreport.php">Pass History</a></li>
    			<li>
					<a class="nav-link scrollto" href="editprofile.php?userid=<?php echo enrcryptdatafun($_SESSION['studentiduser']); ?>">Edit Profile</a>
				</li>
				<li><a class="nav-link scrollto" href="logout.php">Logout</a></li>
			<?php } ?>
        </ul>
        
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->
    </div>
  </header><!-- End Header -->