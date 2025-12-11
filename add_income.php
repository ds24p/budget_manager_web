<?php
session_start();

if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) {
    header('Location: log_in.php');
    exit();
}

require_once 'connect.php';

try {
    $db = new mysqli($host, $db_user, $db_password, $db_name);
    
    if ($db->connect_errno != 0) {
        throw new Exception(mysqli_connect_errno());
    } else {
        $user_id = $_SESSION['user_id'];
        
        $query = "SELECT id, name FROM incomes_category_assigned_to_users WHERE user_id = '$user_id'";
        $result = $db->query($query);
        
        if (!$result) {
            throw new Exception($db->error);
        }
        
        $categories = [];
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }
        
        $result->free();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $amount = $_POST['amount'];
            $date = $_POST['date'];
            $category_id = $_POST['category'];
            $comment = $_POST['comment'];
            
            if (!empty($amount) && !empty($date) && !empty($category_id)) {
                $amount = $db->real_escape_string($amount);
                $date = $db->real_escape_string($date);
                $category_id = $db->real_escape_string($category_id);
                $comment = $db->real_escape_string($comment);
                
                $insert_query = "INSERT INTO incomes (user_id, income_category_assigned_to_user_id, amount, date_of_income, income_comment) 
                                VALUES ('$user_id', '$category_id', '$amount', '$date', '$comment')";
                
                if ($db->query($insert_query)) {
                    $_SESSION['success_message'] = 'Income added successfully!';
                    header('Location: dashboard.php');
                    exit();
                } else {
                    $error_message = 'Error adding income. Please try again.';
                }
            } else {
                $error_message = 'Please fill in all required fields.';
            }
        }
        
        $db->close();
    }
} catch (Exception $e) {
    echo '<span style="color:red;">Server error! Please try again later.</span>';
    echo '<br>Error info: ' . $e->getMessage();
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
    <title>Add Income</title>
  </head>
  <body>
    <header>
      <nav class="navbar-custom" aria-label="Main navigation">
        <div class="container d-flex justify-content-between align-items-center">
          <a href="homepage.php" class="navbar-brand"></a>

          <ul class="nav d-none d-lg-flex">
            <li class="nav-item"><a class="nav-link text-white active" href="add_income.php">Add Income</a></li>
            <li class="nav-item"><a class="nav-link text-white active" href="add_expense.php">Add Expense</a></li>
            <li class="nav-item"><a class="nav-link text-white active" href="dashboard.php">View Balance</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="settings.php">Settings</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="log_out.php">Log out</a></li>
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
        <li><a href="add_income.php">Add Income</a></li>
        <li><a href="add_expense.php">Add Expense</a></li>
        <li><a href="dashboard.php">View Balance</a></li>
        <li><a href="settings.php">Settings</a></li>
        <li><a href="log_out.php">Log out</a></li>
      </ul>
    </nav>

    <div class="container">
      <div class="budget-hero text-center">
        <h1 class="display-5 fw-bold">Add Income</h1>
        <div class="col-lg-6 mx-auto">
          
          <?php if (isset($error_message)): ?>
            <div class="alert alert-danger mt-3" role="alert">
              <?php echo $error_message; ?>
            </div>
          <?php endif; ?>

          <form method="POST" action="add_income.php" class="mt-4">
            <div class="mb-3 text-start">
              <label for="amount" class="form-label">Amount *</label>
              <input type="number" class="form-control" id="amount" name="amount" step="0.01" required placeholder="Enter amount">
            </div>

            <div class="mb-3 text-start">
              <label for="date" class="form-label">Date *</label>
              <input type="date" class="form-control" id="date" name="date" value="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <div class="mb-3 text-start">
              <label for="category" class="form-label">Category *</label>
              <select class="form-select" id="category" name="category" required>
                <option value="">Select category...</option>
                <?php foreach ($categories as $cat): ?>
                  <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="mb-3 text-start">
              <label for="comment" class="form-label">Comment (optional)</label>
              <textarea class="form-control" id="comment" name="comment" rows="3" placeholder="Add a note..."></textarea>
            </div>

            <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
              <button type="submit" class="btn btn-primary">Add Income</button>
              <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
            </div>
          </form>
        </div>
      </div>
    </div>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
    <script src="menu.js"></script>
    <script src="validation_add_income.js"></script>
  </body>
</html>