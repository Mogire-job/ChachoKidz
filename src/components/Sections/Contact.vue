<template>
  <section id="contact" class="color-section">
    <div class="container pb-5 pb-lg-3">
      <div class="row">
        <div class="col-lg-8 offset-lg-2"><div class="section-heading"><h2>Contact us</h2></div></div>
        <div class="col-lg-4 text-center">
          <h4>Information</h4>
          <div class="contact-info">
            <p><i class="flaticon-back"></i><a href="mailto:hello@chachokidz.com">hello@chachokidz.com</a></p>
            <p><i class="fa fa-phone margin-icon"></i>Call us +1 456 7890</p>
          </div>
          <p>We are located at Imaginary Fun City, 304.</p>
          <div id="map-canvas"></div>
        </div>
        <div class="col-lg-7 offset-lg-1">
          <h4>Write us</h4>
          <div id="error-message"></div>
          <div id="contact_form">
            <div class="form-group">
              <input type="text" name="name" class="form-control input-field" placeholder="Name" required />
              <input type="email" name="email" class="form-control input-field" placeholder="Email ID" required />
              <input type="text" name="subject" class="form-control input-field" placeholder="Subject" required />
            </div>
            <textarea name="message" id="message" class="textarea-field form-control" rows="4" placeholder="Enter your message" required></textarea>
            <button type="submit" id="submit_btn" value="Submit" class="btn mx-auto">Send message</button>
          </div>
          <div id="contact_results"></div>
        </div>
      </div>
    </div>
  </section>
</template>
<script setup>

</script>