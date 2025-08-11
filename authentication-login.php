<?php
include 'header.php';
include 'config/database.php';
session_start();
$login_error = $login_success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!$email || !$password) {
        $login_error = "Vui lòng nhập đầy đủ thông tin để cá được bơi vào bể!";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            if ($user['role'] === 'admin') {
                $login_success = "Chào mừng cá Admin đã bơi vào hệ thống! Đang chuyển hướng đến bể quản trị...";
                echo '<meta http-equiv="refresh" content="1;url=admin/index.php">';
            } elseif ($user['role'] === 'user') {
                $login_success = "Đăng nhập thành công! Chúc bạn có trải nghiệm tuyệt vời cùng thế giới cá kiểng! Đang chuyển hướng về trang chủ...";
                echo '<meta http-equiv="refresh" content="1;url=index.php">';
            } else {
                $login_error = "Cá này chưa được phép bơi vào hệ thống!";
            }
        } else {
            $login_error = "Ôi! Cá chưa đúng mật khẩu hoặc email rồi, hãy thử lại nhé!";
        }
    }
}
?>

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
          <li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
          <li class="breadcrumb-item"><a href="javascript:;">Authentication</a></li>
          <li class="breadcrumb-item active" aria-current="page">Login</li>
        </ol>
      </nav>
    </div>
  </div>
  <!--end breadcrumb-->


  <!--start product details-->
  <section class="section-padding">
    <div class="container">

      <div class="row">
        <div class="col-12 col-lg-6 col-xl-5 col-xxl-4 mx-auto">
          <div class="card rounded-0">
            <div class="card-body p-4">
              <h4 class="mb-0 fw-bold text-center">User Login</h4>
              <hr>
              <?php if ($login_error): ?>
                <div class="alert alert-danger"><?php echo $login_error; ?></div>
              <?php elseif ($login_success): ?>
                <div class="alert alert-success"><?php echo $login_success; ?></div>
              <?php endif; ?>
              <form method="POST" action="">
                <div class="row g-4">
                  <div class="col-12">
                    <label for="loginEmail" class="form-label">Email</label>
                    <input type="email" class="form-control rounded-0" id="loginEmail" name="email" required>
                  </div>
                  <div class="col-12">
                    <label for="loginPassword" class="form-label">Password</label>
                    <input type="password" class="form-control rounded-0" id="loginPassword" name="password" required>
                  </div>
                  <div class="col-12">
                    <a href="javascript:;" class="text-content btn bg-light rounded-0 w-100"><i
                        class="bi bi-lock me-2"></i>Forgot Password</a>
                  </div>
                  <div class="col-12">
                    <hr class="my-0">
                  </div>
                  <div class="col-12">
                    <button type="submit" class="btn btn-dark rounded-0 btn-ecomm w-100">Login</button>
                  </div>
                  <div class="col-12 text-center">
                    <p class="mb-0 rounded-0 w-100">Don't have an account? <a href="javascript:;"
                        class="text-danger">Sign Up</a></p>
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