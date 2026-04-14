<?php require_once('header.php'); ?>
  <main id="main" data-aos="fade-up">
  <section class="breadcrumbs">
      <div class="container">
        <div class="d-flex justify-content-between align-items-center">
          <h2>Contact Us</h2>
          <ol>
            <li><a href="index.html">Home</a></li>
            <li>Contact Us</li>
          </ol>
        </div>
      </div>
    </section><!-- End Breadcrumbs -->
<section id="contact" class="contact">
      <div class="container" data-aos="fade-up">
        <div class="section-title">
          <h3><span>Contact Us</span></h3>
        </div>
        <div class="row" data-aos="fade-up" data-aos-delay="100">
          <div class="col-lg-6 ">
			<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3769.4778397899013!2d74.18750041437754!3d19.130549755228106!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bdd2702686bf15b%3A0xec76153f5b9519fd!2sSamarth%20Gurukul%2CSamarth%20Group%20of%20Institutions.!5e0!3m2!1sen!2sin!4v1679931942722!5m2!1sen!2sin" width="100%" height="400"  style="border:2px solid gray;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
          <div class="col-lg-6">
            <form action="contactsave.php" method="post" role="form" class="php-email-form themefrm">
                <input type="hidden" class="form-control" name="frmcontact" id="frmcontact" value="frmcontact">
              <div class="row">
                <div class="col form-group">
                  <input type="text" class="form-control" name="fname" id="fname" placeholder="Your Name" required>
                </div>
               </div>
              <div class="row">
                <div class="col form-group">
                  <input type="tel" class="form-control" name="mobile" id="mobile" placeholder="Your Mobile No" required>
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
              <div class="my-3">
                <div class="loading">Loading</div>
                <div class="error-message"></div>
                <div class="sent-message">Your message has been sent. Thank you!</div>
              </div>
              <div class="text-center"><button type="submit" name="save" id="save">Send Message</button></div>
            </form>
          </div>
        </div>
      </div>
    </section><!-- End Contact Section -->
</main><!-- End main Section -->
<?php require_once('footer.php'); ?>
