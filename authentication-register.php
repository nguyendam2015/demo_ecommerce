<?php
include 'header.php';
include 'config/database.php';
$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = 'user';
    $address = '';
    if (!$name || !$email || !$phone || !$password) {
        $error = "Please fill in all information so your fish can swim into the tank!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email, your fish can't swim into the tank yet!";
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        if ($stmt->fetch()) {
            $error = "This email already has a fish! Please use another email.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password, role, address) VALUES (:name, :email, :phone, :password, :role, :address)");
            $result = $stmt->execute([
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'password' => $hashed_password,
                'role' => $role,
                'address' => $address
            ]);
            if ($result) {
                $success = "Registration successful! Welcome to the aquarium world!";
            } else {
                $error = "An error occurred, your fish can't swim into the tank yet. Please try again!";
            }
        }
    }
}
?>
<?php include 'header.php'; ?>

<!--end top header-->


<style>
  body, .page-content {
    background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%, #89f7fe 100%, #66a6ff 100%);
    min-height: 100vh;
    background-repeat: no-repeat;
    background-attachment: fixed;
  }
  .card.rounded-0 {
    background: rgba(255,255,255,0.85);
    box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
    border: none;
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
          <li class="breadcrumb-item"><a href="javascript:;">Aquarium Home</a></li>
          <li class="breadcrumb-item"><a href="javascript:;">Aquarium Member Registration</a></li>
          <li class="breadcrumb-item active" aria-current="page">Register</li>
        </ol>
      </nav>
    </div>
  </div>
  <!--end breadcrumb-->

  <!--start product details-->
  <section class="section-padding">
    <div class="container">
      <div class="row">
        <div class="col-12 col-lg-6 col-xl-5 col-xxl-5 mx-auto">
          <div class="card rounded-0">
            <div class="card-body p-4">
              <h4 class="mb-0 fw-bold text-center">Aquarium Member Registration</h4>
              <hr>
              <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
              <?php elseif ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
              <?php endif; ?>
              <form method="POST" action="">
                <div class="row g-4">
                  <div class="col-12">
                    <label for="registerName" class="form-label">Full Name (or Favorite Fish Name)</label>
                    <input type="text" class="form-control rounded-0" id="registerName" name="name" required placeholder="Enter your name or your favorite fish's name">
                  </div>
                  <div class="col-12">
                    <label for="registerPhone" class="form-label">Contact Number</label>
                    <input type="text" class="form-control rounded-0" id="registerPhone" name="phone" required placeholder="Enter your phone number for aquarium contact">
                  </div>
                  <div class="col-12">
                    <label for="registerEmail" class="form-label">Email</label>
                    <input type="email" class="form-control rounded-0" id="registerEmail" name="email" required placeholder="Enter your email to receive aquarium news">
                  </div>
                  <div class="col-12">
                    <label for="registerPassword" class="form-label">Password</label>
                    <input type="password" class="form-control rounded-0" id="registerPassword" name="password" required placeholder="Enter a password to protect your fish">
                  </div>
                  <div class="col-12">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" value="1" id="flexCheckDefault" required>
                      <label class="form-check-label" for="flexCheckDefault">
                        I agree to the aquarium's terms & policies
                      </label>
                    </div>
                  </div>
                  <div class="col-12">
                    <hr class="my-0">
                  </div>
                  <div class="col-12 text-center">
                    <button type="submit" class="btn btn-dark rounded-0 btn-ecomm w-100">Register now to swim into the aquarium!</button>
                  </div>
                </div><!---end row-->
              </form>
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