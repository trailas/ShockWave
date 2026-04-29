<?php 
/****************************************************
 *  REGISTER + BACKEND LOGIC (FINAL VERSION)
 ****************************************************/

// Enable errors
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Start Session
session_start();
require_once "db_connect.php";

$register_error = "";

// Handle Registration Submit
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get sanitized fields
    $name               = trim($_POST['name']);
    $email              = trim($_POST['email']);
    $phone              = trim($_POST['phone']);
    $country            = trim($_POST['country']);
    $region             = trim($_POST['region']);
    $age                = empty($_POST['age']) ? NULL : intval($_POST['age']);
    $password           = trim($_POST['password']);
    $wants_to_help      = isset($_POST['wants_to_help']) ? 1 : 0;
    $private_insurance  = isset($_POST['private_insurance']) ? 1 : 0;

    // Validations
    if (!$name || !$email || !$phone || !$country || !$password) {
        $register_error = "Please fill in all required fields.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $register_error = "Invalid email format.";
    }
    else {

        // Check if email already exists
        $sql = "SELECT id FROM users WHERE email = ? LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $exists = $stmt->get_result();

        if ($exists->num_rows > 0) {
            $register_error = "An account with this email already exists.";
        } 
        else {

            // Hash password
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // Insert new user
            $sql = "INSERT INTO users 
                    (name, email, password_hash, role, phone, country, region, age, wants_to_help, is_helper, private_insurance)
                    VALUES (?, ?, ?, 'citizen', ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);

            $stmt->bind_param(
                "sssssssiii",
                $name, 
                $email, 
                $password_hash,
                $phone, 
                $country, 
                $region,
                $age, 
                $wants_to_help,
                $wants_to_help,
                $private_insurance
            );

            if ($stmt->execute()) {

                // Auto-login user
                $_SESSION['user_id'] = $stmt->insert_id;
                $_SESSION['email']   = $email;
                $_SESSION['name']    = $name;
                $_SESSION['role']    = "citizen";

                // Redirect to map_disasters.php
                header("Location: shockwave-landing.php");
                exit;
            } 
            else {
                $register_error = "Database error: " . $stmt->error;
            }
        }
    }
}
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register - ShockWave</title>
  <link rel="stylesheet" href="../assets/vendor/css/core.css" />
  <link rel="stylesheet" href="../assets/css/demo.css" />
  <link rel="stylesheet" href="../assets/vendor/css/pages/page-auth.css" />
</head>

<body>

<div class="container-xxl">
    <div class="authentication-wrapper authentication-basic container-p-y">
      <div class="authentication-inner py-6">

        <div class="card">
          <div class="card-body">

            <div class="app-brand justify-content-center mb-6">
              <a class="app-brand-link">
                <span class="app-brand-text demo text-heading fw-bold">ShockWave</span>
              </a>
            </div>

            <h4 class="mb-1">Create your account </h4>
            <p class="mb-6">Join the platform and become part of our community.</p>

            <!-- ERROR MESSAGE -->
            <?php if (!empty($register_error)): ?>
              <div class="alert alert-danger"><?= $register_error ?></div>
            <?php endif; ?>

            <form id="formAuthentication" class="mb-6" action="auth_register.php" method="POST">

              <!-- NAME -->
              <div class="mb-6">
                <label class="form-label">Full Name *</label>
                <input type="text" class="form-control" name="name" required />
              </div>

              <!-- EMAIL -->
              <div class="mb-6">
                <label class="form-label">Email *</label>
                <input type="email" class="form-control" name="email" required />
              </div>

              <!-- PHONE -->
              <div class="mb-6">
                <label class="form-label">Phone *</label>
                <input type="text" class="form-control" name="phone" required />
              </div>

              <!-- COUNTRY -->
              <div class="mb-6">
                <label class="form-label">Country *</label>
                <input type="text" class="form-control" name="country" required />
              </div>

              <!-- REGION -->
              <div class="mb-6">
                <label class="form-label">Region (optional)</label>
                <input type="text" class="form-control" name="region" />
              </div>

              <!-- AGE -->
              <div class="mb-6">
                <label class="form-label">Age (optional)</label>
                <input type="number" min="1" max="120" class="form-control" name="age" />
              </div>

              <!-- PASSWORD -->
              <div class="mb-6 form-password-toggle">
                <label class="form-label">Password *</label>
                <div class="input-group input-group-merge">
                  <input type="password" name="password" class="form-control" required />
                </div>
              </div>

              <!-- HELPER CHECKBOX -->
              <div class="mb-6">
                <div class="form-check">
                  <input type="checkbox" class="form-check-input" name="wants_to_help" value="1" />
                  <label class="form-check-label">I want to help in emergencies</label>
                </div>
              </div>

              <!-- PRIVATE INSURANCE CHECKBOX -->
              <div class="mb-6">
                <div class="form-check">
                  <input type="checkbox" class="form-check-input" name="private_insurance" value="1" />
                  <label class="form-check-label">I have private insurance</label>
                </div>
              </div>

              <button class="btn btn-primary d-grid w-100" type="submit">Sign Up</button>
            </form>

            <p class="text-center">
              <span>Already have an account?</span>
              <a href="auth_login.php"><span>Log in instead</span></a>
            </p>

          </div>
        </div>

      </div>
    </div>
</div>

<script src="../assets/vendor/libs/jquery/jquery.js"></script>
<script src="../assets/vendor/js/bootstrap.js"></script>
<script src="../assets/js/main.js"></script>

</body>
</html>
