<?php include('include/header.php'); ?>
<!-- Breadcrumbs -->
      <section class="bg-gray-7">
        <div class="breadcrumbs-custom box-transform-wrap context-dark">
          <div class="container">
            <h3 class="breadcrumbs-custom-title">Careers</h3>
            <div class="breadcrumbs-custom-decor"></div>
          </div>
          <div class="box-transform" style="background-image: url(images/bg-services.jpg);"></div>
        </div>
        <div class="container">
          <ul class="breadcrumbs-custom-path">
            <li><a href="index.php">Home</a></li>
           	<li class="active">Career</li>
          </ul>
        </div>
      </section>
      <!-- Contacts-->
      <section class="section section-lg bg-default text-md-left">
        <div class="container">
          <div class="row row-60 justify-content-center">
            <div class="col-lg-8">
              <h4 class="text-spacing-25 text-transform-none">Apply For Job</h4>
			  <p class="pl-0">We’re working to find new and better ways to help businesses succeed, and we’re looking for people like you to help shape tomorrow at AVCONEXPO.</p>
              <form class="rd-form rd-mailform" data-form-output="form-output-global" data-form-type="contact" method="post" action="job-process.php" enctype="multipart/form-data" >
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
                      <input class="form-input" id="contact-your-job-5" type="text" name="apply_for" data-constraints="@Required">
                      <label class="form-label" for="contact-your-job-5">Apply Post *</label>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-wrap">
                      <input class="form-input" id="contact-phone-5" type="text" name="phone" data-constraints="@Numeric">
                      <label class="form-label" for="contact-phone-5">Your Mobile*</label>
                    </div>
                  </div>
                  
				  <div class="col-12">
                    <div class="form-wrap">
                      <label class="form-label" for="contact-file-5">Resume</label>
                      <input type="file" class="form-input file" id="contact-file-5" name="resume">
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
                      <input class="button button-secondary button-winona" type="submit" value="Apply For Job" name="submit">
                    </div>
                  </div>
				  
				  
				  
                </div>
				<input type='hidden' value="Apply For Job" name="subject">
                
              </form>
            </div>
            <div class="col-lg-4">
              <div class="aside-contacts">
                <div class="row row-30">
                  <div class="col-sm-6 col-lg-12 aside-contacts-item">
                    <p class="aside-contacts-title">Get social</p>
                    <ul class="list-inline contacts-social-list list-inline-sm">
                      <li><a class="icon mdi mdi-facebook" href="https://www.facebook.com/profile.php?id=100094786465776" target="_blank"></a></li>
                      <li><a class="icon mdi mdi-linkedin" href="https://www.linkedin.com/company/avconexpo/" target="_blank"></a></li>
					  <li><a class="icon mdi mdi-twitter" href="https://twitter.com/AVCONEXPO" target="_blank"></a></li>
                    
					                       
                    </ul>
                  </div>
				  
				 
                  <div class="col-sm-6 col-lg-12 aside-contacts-item">
                    <p class="aside-contacts-title">Phone</p>
                    <div class="unit unit-spacing-xs justify-content-center justify-content-md-start">
                      <div class="unit-left"><span class="icon mdi mdi-phone"></span></div>
                      <div class="unit-body"><a class="phone" href="tel:+917007729873">(+91)7007729873</a></div>
                      
                    </div>
					<div class="unit unit-spacing-xs justify-content-center justify-content-md-start">
                      <div class="unit-left"><span class="icon mdi mdi-phone"></span></div>

                      <div class="unit-body"><a class="phone" href="tel:+91786053231">(+91)7860563231</a></div>
                    </div>
                  </div>
                  <div class="col-sm-6 col-lg-12 aside-contacts-item">
                    <p class="aside-contacts-title">E-mail</p>
                    <div class="unit unit-spacing-xs justify-content-center justify-content-md-start">
                      <div class="unit-left"><span class="icon mdi mdi-email-outline"></span></div>
                      <div class="unit-body"><a class="mail" href="mailto:consult@avconexpo.com">consult@avconexpo.com</a></div>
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
      }; 
      
	  
      
    </script>	  
 <script src="https://www.google.com/recaptcha/api.js" async defer></script>       
<?php include('include/footer.php'); ?>