<?php 
session_start();
include('include/header.php'); ?>
<!-- Breadcrumbs -->
      <section class="bg-gray-7">
        <div class="breadcrumbs-custom box-transform-wrap context-dark">
          <div class="container">
            <h3 class="breadcrumbs-custom-title">Contacts</h3>
            <div class="breadcrumbs-custom-decor"></div>
          </div>
          <div class="box-transform" style="background-image: url(images/bg-services.jpg);"></div>
        </div>
        <div class="container">
          <ul class="breadcrumbs-custom-path">
            <li><a href="index.php">Home</a></li>
            <li><a href="career.php">Career</a></li>
            <li class="active">Contacts</li>
          </ul>
        </div>
      </section>
      <!-- Contacts-->
      <section class="section section-lg bg-default text-md-left">
        <div class="container">
          <div class="row row-60 justify-content-center">
            <div class="col-lg-8">
              <h4 class="text-spacing-25 text-transform-none">Message from Us</h4>			   <p>A dream of many ideas coming together, with great passion and an opportunity ceased is how AVCONEXPO was born. Our aim at building AVCONEXPO was to create an entity independent in all aspects of engineering.</p>			   <p>A lot has been planned and a lot of it executed, we are a very subtle organization and we like to create examples from our work, we are more practical than any industry providing our scope of services. We are expanding and will continue to do so, we continue to add new partners to our business and we continue to improve our services.</p>			   <p>Finally, we would like to thank you for visiting our website. We hope the website has been able to profile our company and we hope our services may be of your interest. We assure you of our best services at all times.</p>              <h4 class="text-spacing-25 text-transform-none">Get in Touch</h4>
              <form class="rd-form rd-mailform" data-form-output="form-output-global" data-form-type="contact" method="post" action="contacts-process_test.php">
                <div class="row row-20 gutters-20">
                  <div class="col-md-6">
                    <div class="form-wrap">
                      <input class="form-input" id="contact-your-name-5" type="text" name="name" data-constraints="@Required">
                      <label class="form-label" for="contact-your-name-5">Your Name*</label>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-wrap">
                      <input class="form-input" id="contact-email-5" type="email" name="email" data-constraints="@Email @Required">
                      <label class="form-label" for="contact-email-5">Your E-mail*</label>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-wrap">
                      <!--Select 2-->
                      <select class="form-input" data-minimum-results-for-search="Infinity" data-constraints="@Required" name="services">
                        <option value="">Select a Service</option>
						<option value="business and technical consultancy">Business and Technical Consultancy </option>
                        <option value="project management">Project Management ( Greenfield & Brownfields)</option>
                        <option value="engineering solutions">Engineering solutions</option>
                        <option value="trading and sourcing">Trading and sourcing</option>
						
						<option value="startups">Startups</option>
						<option value="reviving and running the sick industries">Reviving and running the sick industries</option>
						<option value="wellness equipment">Wellness equipment</option>
						<option value="hotel clubs resorts golf course horticulture and landscaping">Hotel, clubs, resorts, Golf course, Horticulture & landscaping</option>
						<option value="blast free mining and rock excavation">Blast free mining and rock excavation</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-wrap">
                      <input class="form-input" id="contact-phone-5" type="text" name="phone" data-constraints="@Numeric">
                      <label class="form-label" for="contact-phone-5">Your Phone*</label>
                    </div>
                  </div>
                  <div class="col-12">
                    <div class="form-wrap">
                      <label class="form-label" for="contact-message-5">Message</label>
                      <textarea class="form-input textarea-lg" id="contact-message-5" name="message" data-constraints="@Required"></textarea>
                    </div>
                  </div>
				  
				  
				  <div class="col-md-6">
                    <div class="form-wrap">
					<input type="hidden" data-constraints="@Required" id="bannerCall" value="" name="bannerCall">
					
                      <div style="transform:scale(0.77);
				-webkit-transform:scale(0.99);background-color:transparent;border:0px solid;
				transform-origin:0 0;
				-webkit-transform-origin:0 0;" class="g-recaptcha"  data-sitekey="6LeJ_QgdAAAAABViYnn552RarCcT-1-ZTmFDG4Eg" data-callback="verifybannerCall" >
				</div>
                    </div>
                  </div>
				  <div class="col-md-6">
                    <div class="form-wrap">
                      <input class="button button-secondary button-winona" type="submit" value="Contact us" name="submit">
                    </div>
                  </div>
				  
				  
				  
                </div>
				<input type='hidden' value="Quick Contact us" name="subject">
                
              </form>
            </div>
            <div class="col-lg-4">
              <div class="aside-contacts">
                <div class="row row-30">
                  <div class="col-sm-6 col-lg-12 aside-contacts-item">
                    <p class="aside-contacts-title">Get social</p>
                    <ul class="list-inline contacts-social-list list-inline-sm">
                      <li><a class="icon mdi mdi-facebook" href="#"></a></li>
                      <li><a class="icon mdi mdi-twitter" href="#"></a></li>
                      <li><a class="icon mdi mdi-instagram" href="#"></a></li>
                      <li><a class="icon mdi mdi-linkedin" href="#"></a></li>
                    </ul>
                  </div>
                  <div class="col-sm-6 col-lg-12 aside-contacts-item">
                    <p class="aside-contacts-title">Phone</p>
                    <div class="unit unit-spacing-xs justify-content-center justify-content-md-start">                      <div class="unit-left"><span class="icon mdi mdi-phone"></span></div>                      <div class="unit-body"><a class="phone" href="tel:+917460841948">+91-7460841948</a></div>                    </div>                    <div class="unit unit-spacing-xs justify-content-center justify-content-md-start">					  <div class="unit-left"><span class="icon mdi mdi-phone"></span></div>                      <div class="unit-body"><a class="phone" href="tel:+919839835339">+91-9839835339</a></div>                    </div>
                  </div>
                  <div class="col-sm-6 col-lg-12 aside-contacts-item">
                    <p class="aside-contacts-title">E-mail</p>
                    <div class="unit unit-spacing-xs justify-content-center justify-content-md-start">
                      <div class="unit-left"><span class="icon mdi mdi-email-outline"></span></div>
                      <div class="unit-body"><a class="mail" href="mailto:consult@avconexpo.com">consult@avconexpo.com</a></div>
                    </div>
                  </div>
                  <div class="col-sm-6 col-lg-12 aside-contacts-item">
                    <p class="aside-contacts-title">Address</p>
                    <div class="unit unit-spacing-xs justify-content-center justify-content-md-start">
                      <div class="unit-left"><span class="icon mdi mdi-map-marker"></span></div>
                      <div class="unit-body"><a class="address" href="#">1/6/55, Sector J, Pocket 6, Sushant Golf City, Lucknow - 226030, UP, India</a></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
<script type="text/javascript"> 
      var verifybannerCall = function(response) {
        document.getElementById("bannerCall").value =response;
		alert(response);
		<?php $_SESSION['captcha']=response; ?>
		
      }; 
</script>	  
<script src="https://www.google.com/recaptcha/api.js" async defer></script>     
<?php include('include/footer.php'); ?>