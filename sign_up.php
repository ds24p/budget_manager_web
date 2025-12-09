<?php
session_start();
require_once "connect.php";
mysqli_report(MYSQLI_REPORT_STRICT);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $validation_ok = true;

    $firstName = trim($_POST['firstName']);
    $email = trim($_POST['email']);
    $password1 = $_POST['password1'];
    $password2 = $_POST['password2'];

    if (strlen($firstName) < 3 || strlen($firstName) > 20) {
        $validation_ok = false;
        $_SESSION['e_firstName'] = "First name must be between 3 - 20 characters long";
    }

    if (!ctype_alnum($firstName)) {
        $validation_ok = false;
        $_SESSION['e_firstName'] = "First name must contain only latin letters and numbers";
    }

    $emailB = filter_var($email, FILTER_SANITIZE_EMAIL);
    if (!filter_var($emailB, FILTER_VALIDATE_EMAIL) || $emailB !== $email) {
        $validation_ok = false;
        $_SESSION['e_email'] = "Enter correct e-mail address!";
    }

    if (strlen($password1) < 8 || strlen($password1) > 20) {
        $validation_ok = false;
        $_SESSION['e_password'] = "Password must be 8 - 20 characters long!";
    }

    if ($password1 !== $password2) {
        $validation_ok = false;
        $_SESSION['e_password'] = "The given passwords are not identical!";
    }

    $password_hash = password_hash($password1, PASSWORD_DEFAULT);

    try {
        $connection = new mysqli($host, $db_user, $db_password, $db_name);
        if ($connection->connect_errno != 0) {
            throw new Exception(mysqli_connect_errno());
        } else {
            $stmt = $connection->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $validation_ok = false;
                $_SESSION['e_email'] = "There already exists an account with this email!";
            }
            $stmt->close();

            $stmt = $connection->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->bind_param("s", $firstName);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $validation_ok = false;
                $_SESSION['e_firstName'] = "This username already exists. Choose a different one.";
            }
            $stmt->close();

            if ($validation_ok) {
                $stmt = $connection->prepare("INSERT INTO users (username, password, email) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $firstName, $password_hash, $email);
                if ($stmt->execute()) {
                    $user_id = $connection->insert_id;

                    $connection->query("INSERT INTO incomes_category_assigned_to_users (user_id, name)
                        SELECT $user_id, name FROM incomes_category_default");

                    $connection->query("INSERT INTO expenses_category_assigned_to_users (user_id, name)
                        SELECT $user_id, name FROM expenses_category_default");

                    $connection->query("INSERT INTO payment_methods_assigned_to_users (user_id, name)
                        SELECT $user_id, name FROM payment_methods_default");

                    $_SESSION['successfull_registration'] = true;
                    header('Location: dashboard.php');
                    exit();
                } else {
                    throw new Exception($connection->error);
                }
            }

            $connection->close();
        }
    } catch (Exception $e) {
        echo '<span style="color:red;">Server error! Try to register later.</span>';
        echo '<br />Developer info: '.$e;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous" />
  <link rel="stylesheet" href="style.css">
  <title>Sign up</title>
</head>
<body>
  <header>
    <nav class="navbar-custom" aria-label="Main navigation">
      <div class="container d-flex justify-content-between align-items-center">
        <a href="homepage.html" class="navbar-brand"></a>
        <ul class="nav d-none d-lg-flex">
          <li class="nav-item"><a class="nav-link text-white active" href="homepage.html">Home</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="log_in.html">Log In</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="sign_up.html">Sign Up</a></li>
        </ul>
        <div class="hamburger d-lg-none">
          <button class="openMenu" aria-label="Open menu">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="white">
              <path d="M3 6h18M3 12h18M3 18h18" stroke="white" stroke-width="2" stroke-linecap="round" />
            </svg>
          </button>
        </div>
      </div>
    </nav>
  </header>

  <div class="overlay"></div>

  <nav class="mobileMenu">
    <button class="closeMenu" aria-label="Close menu">
      <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="white" viewBox="0 0 24 24">
        <path d="M6 6l12 12M6 18L18 6" stroke="white" stroke-width="2" stroke-linecap="round" />
      </svg>
    </button>
    <ul>
      <li><a href="homepage.html">Home</a></li>
      <li><a href="log_in.html">Log In</a></li>
      <li><a href="sign_up.html">Sign Up</a></li>
    </ul>
  </nav>

  <main class="container">
    <section class="budget-hero">
      <h1 class="display-5 fw-bold text-center">Create your account</h1>

      <form id="signupForm" method="post" action="" class="needs-validation" novalidate>
        <div class="mb-3">
          <label for="firstName" class="form-label">First Name</label>
          <input type="text" class="form-control" id="firstName" name="firstName" placeholder="Enter your first name" required minlength="3" maxlength="20">
          <?php
            if (isset($_SESSION['e_firstName'])) {
                echo '<div class="invalid-feedback d-block">'.$_SESSION['e_firstName'].'</div>';
                unset($_SESSION['e_firstName']);
            }
          ?>
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
          <?php
            if (isset($_SESSION['e_email'])) {
                echo '<div class="invalid-feedback d-block">'.$_SESSION['e_email'].'</div>';
                unset($_SESSION['e_email']);
            }
          ?>
        </div>

        <div class="mb-3">
          <label for="password1" class="form-label">Password</label>
          <input type="password" class="form-control" id="password1" name="password1" placeholder="Enter your password" required minlength="8" maxlength="20">
        </div>

        <div class="mb-3">
          <label for="password2" class="form-label">Repeat your password</label>
          <input type="password" class="form-control" id="password2" name="password2" placeholder="Repeat your password" required minlength="8" maxlength="20">
          <?php
            if (isset($_SESSION['e_password'])) {
                echo '<div class="invalid-feedback d-block">'.$_SESSION['e_password'].'</div>';
                unset($_SESSION['e_password']);
            }
          ?>
        </div>

        <button class="w-100 btn btn-primary btn-lg" type="submit">Create Account</button>
      </form>
    </section>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <script src="menu.js"></script>
  <script src="validation_sign_up.js"></script>
 
</body>
</html>
