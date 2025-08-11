<?php
include 'header.php';
session_start();
// Fake user data for demo; replace with real session/user DB fetch in production
$user = [
    'name' => $_SESSION['user_name'] ?? 'Nguyen Van A',
    'profile' => 'xxxxxxd',
    'id' => $_SESSION['user_id'] ?? '123456',
    'avatar' => 'assets/images/profile-default.png',
    'email' => $_SESSION['user_email'] ?? 'user@email.com',
    'phone' => $_SESSION['user_phone'] ?? '0123456789',
];
?>

<!--start page content-->
<div class="page-content" style="min-height:100vh; background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%, #89f7fe 100%, #66a6ff 100%); background-repeat:no-repeat; background-attachment:fixed;">
  <div class="container py-4">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-6">
        <div class="d-flex align-items-center p-3 mb-4" style="background:#7a7676; border-radius:8px;">
          <div style="width:70px; height:70px; background:#ccc; border-radius:4px; overflow:hidden; display:flex; align-items:center; justify-content:center; margin-right:16px; position:relative;">
            <img src="<?php echo $user['avatar']; ?>" alt="Avatar" style="width:100%; height:100%; object-fit:cover;">
            <a href="change-avatar.php" title="Change Avatar" style="position:absolute; bottom:2px; right:2px; background:#0074bc; color:#fff; border-radius:50%; width:28px; height:28px; display:flex; align-items:center; justify-content:center; font-size:1.1rem; border:2px solid #fff;">
              <i class="bi bi-camera"></i>
            </a>
          </div>
          <div class="text-white">
            <div class="fw-bold mb-1"><?php echo htmlspecialchars($user['name']); ?></div>
            <div style="font-size:14px;">Profile page: <?php echo htmlspecialchars($user['profile']); ?></div>
            <div style="font-size:14px;">ID: <?php echo htmlspecialchars($user['id']); ?></div>
            <div style="font-size:14px;">Email: <?php echo htmlspecialchars($user['email']); ?></div>
            <div style="font-size:14px;">Phone: <?php echo htmlspecialchars($user['phone']); ?></div>
          </div>
        </div>
        <a href="account-profile.php" class="btn btn-primary btn-lg w-100 mb-3 d-flex justify-content-between align-items-center" style="background:#0074bc; border:none;">
          <span class="fw-bold">ACCOUNT INFORMATION</span>
          <i class="bi bi-person" style="font-size:1.5rem;"></i>
        </a>
        <a href="edit-profile.php" class="btn btn-outline-primary btn-lg w-100 mb-3 d-flex justify-content-between align-items-center" style="border:2px solid #0074bc;">
          <span class="fw-bold">EDIT PROFILE</span>
          <i class="bi bi-pencil-square" style="font-size:1.5rem;"></i>
        </a>
        <a href="change-password.php" class="btn btn-primary btn-lg w-100 mb-3 d-flex justify-content-between align-items-center" style="background:#0074bc; border:none;">
          <span class="fw-bold">CHANGE PASSWORD</span>
          <i class="bi bi-key" style="font-size:1.5rem;"></i>
        </a>
        <a href="order-history.php" class="btn btn-info btn-lg w-100 mb-3 d-flex justify-content-between align-items-center" style="background:#00bcd4; border:none;">
          <span class="fw-bold">ORDER HISTORY</span>
          <i class="bi bi-clock-history" style="font-size:1.5rem;"></i>
        </a>
        <a href="logout.php" class="btn btn-danger btn-lg w-100 d-flex justify-content-between align-items-center" style="background:#e53935; border:none;">
          <span class="fw-bold">LOGOUT</span>
          <i class="bi bi-box-arrow-right" style="font-size:1.5rem;"></i>
        </a>
      </div>
    </div>
  </div>
</div>
<!--end page content-->

<?php include 'footer.php'; ?>
