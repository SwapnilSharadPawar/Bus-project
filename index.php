<?php require_once('header.php'); ?>
  <!-- ======= Hero Section ======= -->
  <section id="hero" class="d-flex align-items-center">
    <div class="container" data-aos="zoom-out" data-aos-delay="100">
      <h1>Welcome to <br><span>Bus Pass Face Recognition System</span></h1>
      <h2>Digital Pass </h2>
      <div class="d-flex">
        <a href="login.php" class="btn-get-started">Bus Pass Apply</a>
      </div>
    </div>
  </section><!-- End Hero -->
  <main id="main">
    <!-- ======= Featured Services Section ======= -->
    <section id="featured-services" class="featured-services ">
      <div class="container" data-aos="fade-up">
        <div class="row justify-content-center">
            <?php if(!$_SESSION['studentiduser']){  ?>
				 <div class="col-md-6 col-lg-3 col-6 mb-3 mb-lg-0 text-center featurservblock" onclick="window.location.href='registration.php'">
                    <div class="icon-box" data-aos="fade-up" data-aos-delay="100">
                      <div class="icon"><i class="bx bx-file"></i></div>
                      <h4 class="title"><a href="javascript:void(0)">Create Account</a></h4>
                      <?php /* <p class="description">Create An Account By Registering, And Wait Until Verify Account By Admin.</p> */ ?>
                    </div>
                  </div>
                  <div class="col-md-6 col-lg-3 col-6 mb-3 mb-lg-0 text-center featurservblock"  onclick="window.location.href='login.php'">
                    <div class="icon-box" data-aos="fade-up" data-aos-delay="200">
                      <div class="icon"><i class="bx bx-list-check"></i></div>
                      <h4 class="title"><a href="javascript:void(0)">Login</a></h4>
                      <?php /* <p class="description">Only Verified User Can Login, Receive Verification Mail On Registered E-Mail ID</p>*/ ?>
                    </div>
                  </div>
                  
            <?php } if($_SESSION['studentiduser']){  ?>
                 <div class="col-md-6 col-lg-3 col-6 mb-3 mb-lg-0 text-center featurservblock"  onclick="window.location.href='editprofile.php?userid=<?php echo enrcryptdatafun($_SESSION['studentiduser']); ?>'">
                    <div class="icon-box" data-aos="fade-up" data-aos-delay="100">
                      <div class="icon"><i class="bx bx-file"></i></div>
                      <h4 class="title"><a href="javascript:void(0)">Edit Profile</a></h4>
                    </div>
                  </div>
                  <?php  if($_SESSION['roleid']=='3'){ ?>
                    <div class="col-md-6 col-lg-3 col-6 mb-3 mb-lg-0 text-center featurservblock"  onclick="window.location.href='buspassapply.php'">
                        <div class="icon-box" data-aos="fade-up" data-aos-delay="300">
                          <div class="icon"><i class="bx bx-tachometer"></i></div>
                          <h4 class="title"><a href="javascript:void(0)">Apply For Pass</a></h4>
                          <?php /* <p class="description">After Login User Can Apply For Pass.</p>*/ ?>
                        </div>
                      </div>
                  <?php } ?>
                  <?php if($_SESSION['roleid']=='2'){ ?>
                    <div class="col-md-6 col-lg-3 col-6 mb-3 mb-lg-0 text-center featurservblock"  onclick="window.location.href='attendance.php'">
                        <div class="icon-box" data-aos="fade-up" data-aos-delay="100">
                          <div class="icon"><i class="bx bx-file"></i></div>
                          <h4 class="title"><a href="javascript:void(0)">attendance</a></h4>
                        </div>
                      </div>
                  <?php } ?>
                  <div class="col-md-6 col-lg-3 col-6 mb-3 mb-lg-0 text-center featurservblock"  onclick="window.location.href='logout.php'">
                    <div class="icon-box" data-aos="fade-up" data-aos-delay="200">
                      <div class="icon"><i class="bx bx-list-check"></i></div>
                      <h4 class="title"><a href="javascript:void(0)">logout</a></h4>
                    </div>
                  </div>
				
			<?php } ?>
         
          
        </div>
      </div>
    </section><!-- End Featured Services Section -->
    <!-- ======= About Section ======= -->
    <section id="about" class="about section-bg">
      <div class="container" data-aos="fade-up">
        <div class="section-title">
          <h2>About</h2>
          <h3>Find Out More <span>About Us</span></h3>
        </div>
        <div class="row">
        <?php 
            $query="select * from tblaboutus where datatype='aboutus' and hideshow='Y' limit 1";
            $resultsc=mysqli_query($con,$query);
            $rows=mysqli_fetch_assoc($resultsc); ?>
            <?php if($rows['featureimg']!=""){ ?>
              <div class="col-lg-5 px-5" data-aos="fade-right" data-aos-delay="100">
                <img src="admin/<?php echo $rows['featureimg']; ?>" class="img-fluid" alt="<?php echo $rows['datatype']; ?>">
              </div>
            <?php } ?>
          <div class="<?php if($rows['featureimg']!=""){ ?>col-lg-7<?php }else{ ?>col-lg-12<?php } ?> pt-4 pt-lg-0 content" data-aos="fade-up" data-aos-delay="100">
            <p><?php echo $rows['datainfo']; ?></p>
          </div>
        </div>
      </div>
    </section><!-- End About Section -->
    <!-- ======= Services Section ======= -->
    <section id="services" class="services">
      <div class="container" data-aos="fade-up">
        <div class="section-title">
          <h2>Advantages</h2>
          <h3>Check System <span>Advantages</span></h3>
        </div>
        <div class="row">
          <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
            <div class="icon-box">
              <div class="icon"><i class="bx bxl-dribbble"></i></div>
              <h4><a href="">Automated System</a></h4>
              <p>The previous working system is the manual system. So we converted into automated system.</p>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4 mt-md-0" data-aos="zoom-in" data-aos-delay="200">
            <div class="icon-box">
              <div class="icon"><i class="bx bx-file"></i></div>
              <h4><a href="">Easy</a></h4>
              <p>In the Computerize system bus pass registration and renewal process are easy and accessible from anywhere,anytime.
			  </p>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4 mt-lg-0" data-aos="zoom-in" data-aos-delay="300">
            <div class="icon-box">
              <div class="icon"><i class="bx bx-tachometer"></i></div>
              <h4><a href="">Storage Type </a></h4>
              <p>We store data computarized so don't need to maintain files</p>
            </div>
          </div>
        </div>
      </div>
    </section><!-- End Services Section -->
    <?php /*
    <!-- ======= Portfolio Section ======= -->
    <section id="portfolio" class="portfolio section-bg">
      <div class="container" data-aos="fade-up">
        <div class="section-title">
          <h2>Portfolio</h2>
          <h3>Check our <span>Portfolio</span></h3>
        </div>
        <div class="row" data-aos="fade-up" data-aos-delay="100">
          <div class="col-lg-12 d-flex justify-content-center">
            <ul id="portfolio-flters">
              <li data-filter="*" class="filter-active">All</li>
              <li data-filter=".filter-app">App</li>
              <li data-filter=".filter-card">Card</li>
              <li data-filter=".filter-web">Web</li>
            </ul>
          </div>
        </div>
        <div class="row portfolio-container" data-aos="fade-up" data-aos-delay="200">
          <div class="col-lg-4 col-md-6 portfolio-item filter-app">
            <img src="assets/img/portfolio/portfolio-1.jpg" class="img-fluid" alt="">
            <div class="portfolio-info">
              <h4>App 1</h4>
              <p>App</p>
              <a href="assets/img/portfolio/portfolio-1.jpg" data-gallery="portfolioGallery" class="portfolio-lightbox preview-link" title="App 1"><i class="bx bx-plus"></i></a>
              <a href="portfolio-details.html" class="details-link" title="More Details"><i class="bx bx-link"></i></a>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 portfolio-item filter-web">
            <img src="assets/img/portfolio/portfolio-2.jpg" class="img-fluid" alt="">
            <div class="portfolio-info">
              <h4>Web 3</h4>
              <p>Web</p>
              <a href="assets/img/portfolio/portfolio-2.jpg" data-gallery="portfolioGallery" class="portfolio-lightbox preview-link" title="Web 3"><i class="bx bx-plus"></i></a>
              <a href="portfolio-details.html" class="details-link" title="More Details"><i class="bx bx-link"></i></a>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 portfolio-item filter-app">
            <img src="assets/img/portfolio/portfolio-3.jpg" class="img-fluid" alt="">
            <div class="portfolio-info">
              <h4>App 2</h4>
              <p>App</p>
              <a href="assets/img/portfolio/portfolio-3.jpg" data-gallery="portfolioGallery" class="portfolio-lightbox preview-link" title="App 2"><i class="bx bx-plus"></i></a>
              <a href="portfolio-details.html" class="details-link" title="More Details"><i class="bx bx-link"></i></a>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 portfolio-item filter-card">
            <img src="assets/img/portfolio/portfolio-4.jpg" class="img-fluid" alt="">
            <div class="portfolio-info">
              <h4>Card 2</h4>
              <p>Card</p>
              <a href="assets/img/portfolio/portfolio-4.jpg" data-gallery="portfolioGallery" class="portfolio-lightbox preview-link" title="Card 2"><i class="bx bx-plus"></i></a>
              <a href="portfolio-details.html" class="details-link" title="More Details"><i class="bx bx-link"></i></a>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 portfolio-item filter-web">
            <img src="assets/img/portfolio/portfolio-5.jpg" class="img-fluid" alt="">
            <div class="portfolio-info">
              <h4>Web 2</h4>
              <p>Web</p>
              <a href="assets/img/portfolio/portfolio-5.jpg" data-gallery="portfolioGallery" class="portfolio-lightbox preview-link" title="Web 2"><i class="bx bx-plus"></i></a>
              <a href="portfolio-details.html" class="details-link" title="More Details"><i class="bx bx-link"></i></a>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 portfolio-item filter-app">
            <img src="assets/img/portfolio/portfolio-6.jpg" class="img-fluid" alt="">
            <div class="portfolio-info">
              <h4>App 3</h4>
              <p>App</p>
              <a href="assets/img/portfolio/portfolio-6.jpg" data-gallery="portfolioGallery" class="portfolio-lightbox preview-link" title="App 3"><i class="bx bx-plus"></i></a>
              <a href="portfolio-details.html" class="details-link" title="More Details"><i class="bx bx-link"></i></a>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 portfolio-item filter-card">
            <img src="assets/img/portfolio/portfolio-7.jpg" class="img-fluid" alt="">
            <div class="portfolio-info">
              <h4>Card 1</h4>
              <p>Card</p>
              <a href="assets/img/portfolio/portfolio-7.jpg" data-gallery="portfolioGallery" class="portfolio-lightbox preview-link" title="Card 1"><i class="bx bx-plus"></i></a>
              <a href="portfolio-details.html" class="details-link" title="More Details"><i class="bx bx-link"></i></a>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 portfolio-item filter-card">
            <img src="assets/img/portfolio/portfolio-8.jpg" class="img-fluid" alt="">
            <div class="portfolio-info">
              <h4>Card 3</h4>
              <p>Card</p>
              <a href="assets/img/portfolio/portfolio-8.jpg" data-gallery="portfolioGallery" class="portfolio-lightbox preview-link" title="Card 3"><i class="bx bx-plus"></i></a>
              <a href="portfolio-details.html" class="details-link" title="More Details"><i class="bx bx-link"></i></a>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 portfolio-item filter-web">
            <img src="assets/img/portfolio/portfolio-9.jpg" class="img-fluid" alt="">
            <div class="portfolio-info">
              <h4>Web 3</h4>
              <p>Web</p>
              <a href="assets/img/portfolio/portfolio-9.jpg" data-gallery="portfolioGallery" class="portfolio-lightbox preview-link" title="Web 3"><i class="bx bx-plus"></i></a>
              <a href="portfolio-details.html" class="details-link" title="More Details"><i class="bx bx-link"></i></a>
            </div>
          </div>
        </div>
      </div>
    </section><!-- End Portfolio Section -->
    */ ?>
    <!-- ======= Contact Section ======= -->
    <section id="contact" class="contact mb-5">
      <div class="container" data-aos="fade-up">
        <div class="section-title">
          <h2>Contact</h2>
          <h3><span>Contact Us</span></h3>
        </div>
        <div class="row" data-aos="fade-up" data-aos-delay="100">
          <div class="col-lg-6 ">
			<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3769.4778397899013!2d74.18750041437754!3d19.130549755228106!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bdd2702686bf15b%3A0xec76153f5b9519fd!2sSamarth%20Gurukul%2CSamarth%20Group%20of%20Institutions.!5e0!3m2!1sen!2sin!4v1679931942722!5m2!1sen!2sin" width="100%" height="380"  style="border:1px solid gray;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
          <div class="col-lg-6">
            <form action="contactsave.php" method="post" role="form" class="php-email-form themefrm">
              <div class="row">
                <div class="col form-group">
                  <input type="text" class="form-control" name="fname" id="fname" placeholder="Your Name" required>
                </div>
                <div class="col form-group">
                  <input type="email" class="form-control" name="emailid" id="emailid" placeholder="Your Email" required>
                </div>
              </div>
              <div class="form-group">
                <input type="text" class="form-control" name="subject" id="subject" placeholder="Subject" required>
              </div>
              <div class="form-group">
                <textarea class="form-control" name="message" rows="5" placeholder="Message" required></textarea>
              </div>
              <div class="text-center"><button type="submit" name="save" id="save">Send Message</button></div>
            </form>
          </div>
        </div>
      </div>
    </section><!-- End Contact Section -->
  </main><!-- End #main -->
<?php require_once('footer.php'); ?>
