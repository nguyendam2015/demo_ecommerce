<?php include 'header.php'; ?>

<!--end top header-->



<style>
  body, .page-content {
    background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%, #89f7fe 100%, #66a6ff 100%);
    min-height: 100vh;
    background-repeat: no-repeat;
    background-attachment: fixed;
  }
  .card, .border, .p-3, .p-4 {
    background: rgba(255,255,255,0.85) !important;
    box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.10);
    border: none !important;
    border-radius: 18px !important;
  }
  .btn-ecomm, .btn-dark {
    background: linear-gradient(90deg, #43cea2 0%, #185a9d 100%);
    color: #fff !important;
    border: none;
    border-radius: 8px !important;
    transition: background 0.3s;
  }
  .btn-ecomm:hover, .btn-dark:hover {
    background: linear-gradient(90deg, #185a9d 0%, #43cea2 100%);
    color: #fff !important;
  }
  .form-control:focus {
    border-color: #43cea2;
    box-shadow: 0 0 0 0.2rem rgba(67,206,162,.25);
  }
  .breadcrumb {
    background: rgba(255,255,255,0.7);
    border-radius: 8px;
  }
  .alert-danger, .alert-success {
    border-radius: 8px;
  }
  .separator .line {
    background: linear-gradient(90deg, #43cea2 0%, #185a9d 100%);
    height: 3px;
    border-radius: 2px;
  }
</style>
<!--start page content-->
<div class="page-content">


  <!--start breadcrumb-->
  <div class="py-4 border-bottom">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
          <li class="breadcrumb-item"><a href="javascript:;">Pages</a></li>
          <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
        </ol>
      </nav>
    </div>
  </div>
  <!--end breadcrumb-->


  <!--start product details-->
  <section class="section-padding">
    <div class="container">

      <div class="separator mb-3">
        <div class="line"></div>
        <h3 class="mb-0 h3 fw-bold">Find Us Map</h3>
        <div class="line"></div>
      </div>

      <div class="border p-3">
        <iframe class="w-100" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d805184.6320105711!2d144.49269039866502!3d-37.971237001538135!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad646b5d2ba4df7%3A0x4045675218ccd90!2sMelbourne%20VIC%2C%20Australia!5e0!3m2!1sen!2sin!4v1654250375825!5m2!1sen!2sin" height="450" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>

      <div class="separator my-3">
        <div class="line"></div>
        <h3 class="mb-0 h3 fw-bold">Why Choose Us</h3>
        <div class="line"></div>
      </div>

      <div class="row g-4">
        <div class="col-xl-8">
          <div class="p-4 border">
            <form>
              <div class="form-body">
                <h4 class="mb-0 fw-bold">Drop Us a Line</h4>
                <div class="my-3 border-bottom"></div>
                <div class="mb-3">
                  <label class="form-label">Enter Your Name</label>
                  <input type="text" class="form-control rounded-0">
                </div>
                <div class="mb-3">
                  <label class="form-label">Enter Email</label>
                  <input type="text" class="form-control rounded-0">
                </div>
                <div class="mb-3">
                  <label class="form-label">Phone Number</label>
                  <input type="text" class="form-control rounded-0">
                </div>
                <div class="mb-3">
                  <label class="form-label">Message</label>
                  <textarea class="form-control rounded-0" rows="4" cols="4"></textarea>
                </div>
                <div class="mb-0">
                  <a href="thank-you.html" class="btn btn-dark btn-ecomm">Send Message</a>
                </div>
              </div>
            </form>
          </div>
        </div>
        <div class="col-xl-4">
          <div class="p-3 border">
            <div class="address mb-3">
              <h5 class="mb-0 fw-bold">Address</h5>
              <p class="mb-0 font-12">123 Street Name, City, Australia</p>
            </div>
            <hr>
            <div class="phone mb-3">
              <h5 class="mb-0 fw-bold">Phone</h5>
              <p class="mb-0 font-13">Toll Free (123) 472-796</p>
              <p class="mb-0 font-13">Mobile : +91-9910XXXX</p>
            </div>
            <hr>
            <div class="email mb-3">
              <h5 class="mb-0 fw-bold">Email</h5>
              <p class="mb-0 font-13">mail@example.com</p>
            </div>
            <hr>
            <div class="working-days mb-0">
              <h5 class="mb-0 fw-bold">Working Days</h5>
              <p class="mb-0 font-13">Mon - FRI / 9:30 AM - 6:30 PM</p>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>
  <!--start product details-->

</div>
<!--end page content-->

<?php include 'footer.php'; ?>