<?php
session_start();

if ((isset($_SESSION['logged'])) && ($_SESSION['logged'] == true)) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email']) && isset($_POST['password'])) {
    
    require_once "connect.php";
    mysqli_report(MYSQLI_REPORT_STRICT);
    
    try {
        $connection = new mysqli($host, $db_user, $db_password, $db_name);
        
        if ($connection->connect_errno != 0) {
            throw new Exception(mysqli_connect_errno());
        } else {
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            
            $email = htmlentities($email, ENT_QUOTES, "UTF-8");
            
            $stmt = $connection->prepare("SELECT id, username, password, email FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                
                if (password_verify($password, $row['password'])) {
                    $_SESSION['logged'] = true;
                    $_SESSION['user_id'] = $row['id'];
                    $_SESSION['username'] = $row['username'];
                    $_SESSION['email'] = $row['email'];
                    
                    $stmt->close();
                    $connection->close();
                    
                    header('Location: dashboard.php');
                    exit();
                } else {
                    $error = 'Invalid email or password.';
                }
            } else {
                $error = 'Invalid email or password.';
            }
            
            $stmt->close();
            $connection->close();
        }
    } catch (Exception $e) {
        $error = 'Server error! Please try again later.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
    <link rel="stylesheet" href="style.css" />
    <title>Log In</title>
  </head>
  <body>
    <header>
      <nav class="navbar-custom" aria-label="Main navigation">
        <div class="container d-flex justify-content-between align-items-center">

          <a href="homepage.html" class="navbar-brand"></a>

          <ul class="nav d-none d-lg-flex">
            <li class="nav-item"><a class="nav-link text-white" href="homepage.html">Home</a></li>
            <li class="nav-item"><a class="nav-link text-white active" href="log_in.php">Log In</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="sign_up.php">Sign Up</a></li>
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
        <li><a href="log_in.php">Log In</a></li>
        <li><a href="sign_up.php">Sign Up</a></li>
      </ul>
    </nav>

    <main class="container">
      <section class="budget-hero text-center">
        <h1 class="display-5 fw-bold">Please sign in</h1>

        <div class="col-lg-8 mx-auto">
          <form method="POST" action="log_in.php">
            <div class="form-floating mb-3">
              <input
                type="email"
                class="form-control"
                id="floatingInput"
                name="email"
                placeholder="name@example.com"
                required
              />
              <label for="floatingInput">Email address</label>
            </div>

            <div class="form-floating mb-3">
              <input
                type="password"
                class="form-control"
                id="floatingPassword"
                placeholder="Password"
                name="password"
                required
              />
              <label for="floatingPassword">Password</label>
            </div>

            <div class="form-check text-start my-3">
              <input
                class="form-check-input"
                type="checkbox"
                value="remember-me"
                id="checkDefault"
              />
              <label class="form-check-label" for="checkDefault">
                Remember me
              </label>
            </div>

            <?php
            if (!empty($error)) {
                echo '<div class="text-danger mb-3">' . $error . '</div>';
            }
            ?>

            <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
              <button
                type="submit"
                class="btn btn-primary btn-lg px-4 gap-3"
              >
                Log In
              </button>
            </div>
          </form>
        </div>
      </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="menu.js"></script>
    <script src="script_login.js"></script>
  </body>
</html>