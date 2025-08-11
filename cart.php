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
</style>
<!--start page content-->
<div class="page-content">


  <!--start breadcrumb-->
  <div class="py-4 border-bottom">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
          <li class="breadcrumb-item"><a href="javascript:;">Shop</a></li>
          <li class="breadcrumb-item active" aria-current="page">Cart</li>
        </ol>
      </nav>
    </div>
  </div>
  <!--end breadcrumb-->


  <!--start product details-->
  <section class="section-padding">
    <div class="container">
      <div class="d-flex align-items-center px-3 py-2 border mb-4">
        <div class="text-start">
          <h4 class="mb-0 h4 fw-bold">My Aquarium Bag (8 fish)</h4>
        </div>
        <div class="ms-auto">
          <button type="button" class="btn btn-light btn-ecomm">Continue exploring fish</button>
        </div>
      </div>
      <div class="row g-4">
        <div class="col-12 col-xl-8">

          <div class="card rounded-0 mb-3">
            <div class="card-body">
              <div class="d-flex flex-column flex-lg-row gap-3">
                <div class="product-img">
                  <img src="assets/images/featured-products/01.webp" width="150" alt="">
                </div>
                <div class="product-info flex-grow-1">
                  <h5 class="fw-bold mb-0">Betta Fish - Siamese Fighting Fish</h5>
                  <div class="product-price d-flex align-items-center gap-2 mt-3">
                    <div class="h6 fw-bold">$458</div>
                    <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                    <div class="h6 fw-bold text-danger">(70% off)</div>
                  </div>
                </div>
                <div class="d-none d-lg-block vr"></div>
                <div class="d-grid gap-2 align-self-start align-self-lg-center">
                  <button type="button" class="btn btn-ecomm"><i class="bi bi-x-lg me-2"></i>Remove</button>
                  <button type="button" class="btn dark btn-ecomm"><i class="bi bi-suit-heart me-2"></i>Move to Wishlist</button>
                </div>
              </div>
            </div>
          </div>

          <div class="card rounded-0 mb-3">
            <div class="card-body">
              <div class="d-flex flex-column flex-lg-row gap-3">
                <div class="product-img">
                  <img src="assets/images/featured-products/02.webp" width="150" alt="">
                </div>
                <div class="product-info flex-grow-1">
                  <h5 class="fw-bold mb-0">Neon Tetra</h5>
                  <div class="product-price d-flex align-items-center gap-2 mt-3">
                    <div class="h6 fw-bold">$458</div>
                    <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                    <div class="h6 fw-bold text-danger">(70% off)</div>
                  </div>
                </div>
                <div class="d-none d-lg-block vr"></div>
                <div class="d-grid gap-2 align-self-start align-self-lg-center">
                  <button type="button" class="btn btn-ecomm"><i class="bi bi-x-lg me-2"></i>Remove</button>
                  <button type="button" class="btn dark btn-ecomm"><i class="bi bi-suit-heart me-2"></i>Move to Wishlist</button>
                </div>
              </div>
            </div>
          </div>

          <div class="card rounded-0 mb-3">
            <div class="card-body">
              <div class="d-flex flex-column flex-lg-row gap-3">
                <div class="product-img">
                  <img src="assets/images/featured-products/03.webp" width="150" alt="">
                </div>
                <div class="product-info flex-grow-1">
                  <h5 class="fw-bold mb-0">Guppy Fish</h5>
                  <div class="product-price d-flex align-items-center gap-2 mt-3">
                    <div class="h6 fw-bold">$458</div>
                    <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                    <div class="h6 fw-bold text-danger">(70% off)</div>
                  </div>
                </div>
                <div class="d-none d-lg-block vr"></div>
                <div class="d-grid gap-2 align-self-start align-self-lg-center">
                  <button type="button" class="btn btn-ecomm"><i class="bi bi-x-lg me-2"></i>Remove</button>
                  <button type="button" class="btn dark btn-ecomm"><i class="bi bi-suit-heart me-2"></i>Move to Wishlist</button>
                </div>
              </div>
            </div>
          </div>

          <div class="card rounded-0 mb-3">
            <div class="card-body">
              <div class="d-flex flex-column flex-lg-row gap-3">
                <div class="product-img">
                  <img src="assets/images/featured-products/07.webp" width="150" alt="">
                </div>
                <div class="product-info flex-grow-1">
                  <h5 class="fw-bold mb-0">Molly Fish</h5>
                  <div class="product-price d-flex align-items-center gap-2 mt-3">
                    <div class="h6 fw-bold">$458</div>
                    <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                    <div class="h6 fw-bold text-danger">(70% off)</div>
                  </div>
                </div>
                <div class="d-none d-lg-block vr"></div>
                <div class="d-grid gap-2 align-self-start align-self-lg-center">
                  <button type="button" class="btn btn-ecomm"><i class="bi bi-x-lg me-2"></i>Remove</button>
                  <button type="button" class="btn dark btn-ecomm"><i class="bi bi-suit-heart me-2"></i>Move to Wishlist</button>
                </div>
              </div>
            </div>
          </div>

          <div class="card rounded-0 mb-0">
            <div class="card-body">
              <div class="d-flex flex-column flex-lg-row gap-3">
                <div class="product-img">
                  <img src="assets/images/featured-products/05.webp" width="150" alt="">
                </div>
                <div class="product-info flex-grow-1">
                  <h5 class="fw-bold mb-0">Angelfish</h5>
                  <div class="product-price d-flex align-items-center gap-2 mt-3">
                    <div class="h6 fw-bold">$458</div>
                    <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                    <div class="h6 fw-bold text-danger">(70% off)</div>
                  </div>
                </div>
                <div class="d-none d-lg-block vr"></div>
                <div class="d-grid gap-2 align-self-start align-self-lg-center">
                  <button type="button" class="btn btn-ecomm"><i class="bi bi-x-lg me-2"></i>Remove</button>
                  <button type="button" class="btn dark btn-ecomm"><i class="bi bi-suit-heart me-2"></i>Move to Wishlist</button>
                </div>
              </div>
            </div>
          </div>

        </div>
        <div class="col-12 col-xl-4">
          <div class="card rounded-0 mb-3">
            <div class="card-body">
              <h5 class="fw-bold mb-4">Order Summary</h5>
              <div class="hstack align-items-center justify-content-between">
                <p class="mb-0">Fish Bag Total</p>
                <p class="mb-0">$599.00</p>
              </div>
              <hr>
              <div class="hstack align-items-center justify-content-between">
                <p class="mb-0">Fish Discount</p>
                <p class="mb-0 text-success">- $178.00</p>
              </div>
              <hr>
              <div class="hstack align-items-center justify-content-between">
                <p class="mb-0">Delivery (Aquarium Express)</p>
                <p class="mb-0">$29.00</p>
              </div>
              <hr>
              <div class="hstack align-items-center justify-content-between fw-bold text-content">
                <p class="mb-0">Total Amount</p>
                <p class="mb-0">$393.00</p>
              </div>
              <div class="d-grid mt-4">
                <button type="button" class="btn btn-dark btn-ecomm py-3 px-5">Place Order & Swim Home!</button>
              </div>
            </div>
          </div>
          <div class="card rounded-0">
            <div class="card-body">
              <h5 class="fw-bold mb-4">Apply Fish Coupon</h5>
              <div class="input-group">
                <input type="text" class="form-control rounded-0" placeholder="Enter your fish coupon code">
                <button class="btn btn-dark btn-ecomm rounded-0" type="button">Apply</button>
              </div>
            </div>
          </div>


        </div>
      </div><!--end row-->

    </div>
  </section>
  <!--start product details-->




</div>
<!--end page content-->

<?php include 'footer.php'; ?>
</div>
</div>
<div class="offcanvas-footer p-3 border-top">
  <div class="d-grid">
    <button type="button" class="btn btn-lg btn-dark btn-ecomm px-5 py-3">Checkout & Swim!</button>
  </div>
</div>

</div>
<!--end cat-->


<!--Start Back To Top Button-->
<a href="javaScript:;" class="back-to-top"><i class="bi bi-arrow-up"></i></a>
<!--End Back To Top Button-->


<!-- JavaScript files -->
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/jquery.min.js"></script>
<script src="assets/plugins/slick/slick.min.js"></script>
<script src="assets/js/main.js"></script>
<script src="assets/js/loader.js"></script>


</body>

</html>