<?php require_once('header.php'); ?>
  <main id="main" data-aos="fade-up">
    <section class="breadcrumbs">
      <div class="container">
        <div class="d-flex justify-content-between align-items-center">
          <h2>About Us</h2>
          <ol>
            <li><a href="index.html">Home</a></li>
            <li>About Us</li>
          </ol>
        </div>
      </div>
    </section><!-- End Breadcrumbs -->

    <section id="about" class="about mb-5">
      <div class="container" data-aos="fade-up">
        <div class="section-title">
          <h3>Find Out More <span>About Us</span></h3>
        </div>
        <div class="row mb-5">
            <?php 
                $query="select * from tblaboutus where datatype='aboutus' and hideshow='Y' limit 1";
                $resultsc=mysqli_query($con,$query);
                $rows=mysqli_fetch_assoc($resultsc); ?>
            <?php if($rows['featureimg']!=""){ ?>
          <div class="col-lg-5 px-5" data-aos="fade-right" data-aos-delay="100">
            <img src="assets/img/about.jpg" class="img-fluid" alt="">
          </div>
          <?php } ?>
          <div class="<?php if($rows['featureimg']!=""){ ?>col-lg-7<?php }else{ ?>col-lg-12<?php } ?>  pt-4 pt-lg-0 content" data-aos="fade-up" data-aos-delay="100">
            <p><?php echo $rows['datainfo']; ?></p>
          </div>
        </div>
          <?php 
            $query1="select * from tblaboutus where datatype='ourmission' and hideshow='Y' limit 1";
            $resultsc1=mysqli_query($con,$query1);
            $cnttsc1=mysqli_query($query1);

            $query2="select * from tblaboutus where datatype='ourvission' and hideshow='Y' limit 1";
            $resultsc2=mysqli_query($con,$query2);
            $cnttsc2=mysqli_query($query2);
            
            if($cnttsc1>0 || $cnttsc2>0){
            ?>
        		<div class="row mt-3">
        		    <?php if($cnttsc1>0){
        		        $rows1=mysqli_fetch_assoc($resultsc1);
        		        ?>
                      <div class="col-lg-6 px-2" data-aos="fade-right" data-aos-delay="100">
            			<div class="col-lg-12 p-3 shadow bg-body rounded content">
            				<div class="section-title">
            				  <h3>Our <span>Mission</span></h3>
            				</div>
            				<?php if($rows1['featureimg']!=""){ ?>
                              <div class="col-12 px-5" data-aos="fade-right" data-aos-delay="100">
                                <img src="admin/<?php echo $rows1['featureimg']; ?>" class="img-fluid" alt="<?php echo $rows1['datatype']; ?>">
                              </div>
                            <?php } ?>
            				<p><?php echo $rows1['datainfo']; ?></p>
            			</div>
                      </div>
                  <?php } ?>
                  <?php if($cnttsc2>0){
                    $rows2=mysqli_fetch_assoc($resultsc2);
                    ?>
                      <div class="col-lg-6 px-2" data-aos="fade-left" data-aos-delay="100">
            			<div class="col-lg-12 p-3 shadow bg-body rounded content">
            				<div class="section-title">
            				  <h3>Our <span>Vision</span></h3>
            				</div>
            				<?php if($rows2['featureimg']!=""){ ?>
                              <div class="col-12 px-5" data-aos="fade-right" data-aos-delay="100">
                                <img src="admin/<?php echo $rows2['featureimg']; ?>" class="img-fluid" alt="<?php echo $rows2['datatype']; ?>">
                              </div>
                            <?php } ?>
            				<p><?php echo $rows2['datainfo']; ?></p>
            			</div>
                      </div>
                  <?php } ?>
                </div>
            <?php } ?>
	  </div>
    </section><!-- End About Section -->
  </main><!-- End #main -->
 <?php require_once('footer.php'); ?>
