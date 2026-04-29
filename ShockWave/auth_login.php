<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once "db_connect.php"; // DB connection

$login_error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $login_error = "Please fill in both fields.";
    } else {

        // Query user by email
        $sql = "SELECT id, name, email, password_hash, role 
                FROM users 
                WHERE email = ? 
                LIMIT 1";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();

            // Verify hashed password
            if (password_verify($password, $user['password_hash'])) {

                $_SESSION['user_id']  = $user['id'];
                $_SESSION['name']     = $user['name'];
                $_SESSION['email']    = $user['email'];
                $_SESSION['role']     = $user['role'];

                header("Location: shockwave-landing.php");
                exit;

            } else {
                $login_error = "Incorrect password.";
            }
        } else {
            $login_error = "No user found with this email address.";
        }
    }
}
?>
<!doctype html>
<html
  lang="en"
  class=" layout-wide customizer-hide"
  dir="ltr"
  data-skin="default"
  data-bs-theme="light"
  data-assets-path="../assets/"
  data-template="vertical-menu-template">

<head>
  <meta charset="utf-8" />
  <meta name="viewport"
        content="width=device-width, initial-scale=1.0" />

  <title>Login - ShockWave</title>

  <link rel="stylesheet" href="../assets/vendor/css/core.css" />
  <link rel="stylesheet" href="../assets/css/demo.css" />
  <link rel="stylesheet" href="../assets/vendor/css/pages/page-auth.css" />

  <!-- Tabler Icons -->
  <link rel="stylesheet" href="../assets/vendor/fonts/iconify-icons.css" />
</head>

<body>

<div class="container-xxl">
  <div class="authentication-wrapper authentication-basic container-p-y">
    <div class="authentication-inner py-6">

      <div class="card">
        <div class="card-body">

          <div class="app-brand justify-content-center mb-6">
            <span class="app-brand-text demo text-heading fw-bold">ShockWave</span>
          </div>

          <h4 class="mb-1">Welcome!</h4>
          <p class="mb-6">Please login to your account</p>

          <!-- LOGIN FORM -->
          <form id="formAuthentication" action="auth_login.php" method="POST">

            <div class="mb-6">
              <label for="email" class="form-label">Email</label>
              <input
                type="email"
                class="form-control"
                id="email"
                name="email"
                placeholder="Enter your email"
                required
              />
            </div>

            <!-- PASSWORD FIELD WITH TOGGLE -->
            <div class="mb-6 form-password-toggle">
              <label class="form-label" for="password">Password</label>

              <div class="input-group input-group-merge">
                <input
                  type="password"
                  id="password"
                  class="form-control"
                  name="password"
                  placeholder="••••••••"
                  required
                />

                <span class="input-group-text cursor-pointer" id="togglePassword">
                  <i class="ti tabler-eye-off" id="togglePasswordIcon"></i>
                </span>
              </div>
            </div>

            <div class="mb-6">
              <button class="btn btn-primary d-grid w-100" type="submit">Login</button>
            </div>
            
            <div class="text-center mt-3">
              <span class="text-muted">Don’t have an account?</span>
              <a href="auth_register.php" class="auth-switch-link">Sign up instead</a>
            </div>


          </form>

        </div>
      </div>

    </div>
  </div>
</div>

<!-- Scripts -->
<script src="../assets/vendor/libs/jquery/jquery.js"></script>
<script src="../assets/vendor/js/bootstrap.js"></script>
<script src="../assets/js/main.js"></script>

<!-- WORKING PASSWORD TOGGLE SCRIPT -->
<script>
document.getElementById("togglePassword").addEventListener("click", function () {
    const password = document.getElementById("password");
    const icon = document.getElementById("togglePasswordIcon");

    if (password.type === "password") {
        password.type = "text";
        icon.classList.remove("tabler-eye-off");
        icon.classList.add("tabler-eye");
    } else {
        password.type = "password";
        icon.classList.remove("tabler-eye");
        icon.classList.add("tabler-eye-off");
    }
});
</script>

</body>
</html>
