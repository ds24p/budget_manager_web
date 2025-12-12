<?php
session_start();

if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) {
    header('Location: homepage.html');
    exit();
}

require_once "connect.php";
mysqli_report(MYSQLI_REPORT_STRICT);

$success = '';
$errors = [];
$user_categories = [];
$user_payment_methods = [];

if (isset($_GET['success']) && $_GET['success'] == '1') {
    $success = "Expense added successfully!";
}

try {
    $connection = new mysqli($host, $db_user, $db_password, $db_name);
    
    if ($connection->connect_errno == 0) {
        $user_id = $_SESSION['user_id'];
        
        $stmt = $connection->prepare("SELECT id, name FROM expenses_category_assigned_to_users WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $user_categories[] = $row;
        }
        $stmt->close();
        
        $stmt = $connection->prepare("SELECT id, name FROM payment_methods_assigned_to_users WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $user_payment_methods[] = $row;
        }
        $stmt->close();
        
        $connection->close();
    }
} catch (Exception $e) {
    $errors['general'] = 'Failed loading categories and payment methods.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['form_token']) || !isset($_SESSION['form_token']) || 
        $_POST['form_token'] !== $_SESSION['form_token']) {
        header('Location: add_expense.php');
        exit();
    }
    
    $validation_ok = true;
    
    $amount = trim($_POST['amount']);
    $date = trim($_POST['date']);
    $payment_method_id = trim($_POST['paymentMethod']);
    $category_id = trim($_POST['category']);
    $comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';
    
    if (empty($amount)) {
        $validation_ok = false;
        $errors['amount'] = "Amount is required.";
    } elseif (!is_numeric($amount) || $amount <= 0) {
        $validation_ok = false;
        $errors['amount'] = "Amount must be a number bigger than 0";
    } elseif ($amount > 999999.99) {
        $validation_ok = false;
        $errors['amount'] = "Amount is too large.";
    }
    
    if (empty($date)) {
        $validation_ok = false;
        $errors['date'] = "Date is required.";
    } else {
        $date_obj = DateTime::createFromFormat('Y-m-d', $date);
        if (!$date_obj) {
            $validation_ok = false;
            $errors['date'] = "Invalid date format.";
        } else {
            $today = new DateTime();
            $today->setTime(0, 0, 0);
            $date_obj->setTime(0, 0, 0);
            if ($date_obj > $today) {
                $validation_ok = false;
                $errors['date'] = "Date cannot be in the future.";
            }
        }
    }
    
    if (empty($payment_method_id)) {
        $validation_ok = false;
        $errors['paymentMethod'] = "Payment method is required.";
    } elseif (!is_numeric($payment_method_id)) {
        $validation_ok = false;
        $errors['paymentMethod'] = "Invalid payment method.";
    }
    
    if (empty($category_id)) {
        $validation_ok = false;
        $errors['category'] = "Category is required.";
    } elseif (!is_numeric($category_id)) {
        $validation_ok = false;
        $errors['category'] = "Invalid category.";
    }
    
    if (!empty($comment) && strlen($comment) > 100) {
        $validation_ok = false;
        $errors['comment'] = "Comment is too long (max 100 characters).";
    }
    
    if ($validation_ok) {
        try {
            $connection = new mysqli($host, $db_user, $db_password, $db_name);
            
            if ($connection->connect_errno != 0) {
                throw new Exception(mysqli_connect_errno());
            }
            
            $user_id = $_SESSION['user_id'];
            
            $stmt = $connection->prepare("SELECT id FROM payment_methods_assigned_to_users WHERE id = ? AND user_id = ?");
            $stmt->bind_param("ii", $payment_method_id, $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows == 0) {
                $validation_ok = false;
                $errors['paymentMethod'] = "Invalid payment method selected.";
            }
            $stmt->close();
            
            $stmt = $connection->prepare("SELECT id FROM expenses_category_assigned_to_users WHERE id = ? AND user_id = ?");
            $stmt->bind_param("ii", $category_id, $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows == 0) {
                $validation_ok = false;
                $errors['category'] = "Invalid category selected.";
            }
            $stmt->close();
            
            if ($validation_ok) {
                $stmt = $connection->prepare(
                    "INSERT INTO expenses (user_id, expense_category_assigned_to_user_id, payment_method_assigned_to_user_id, amount, date_of_expense, expense_comment) 
                     VALUES (?, ?, ?, ?, ?, ?)"
                );
                $stmt->bind_param("iiidss", $user_id, $category_id, $payment_method_id, $amount, $date, $comment);
                
                if ($stmt->execute()) {
                    unset($_SESSION['form_token']);
                    header('Location: add_expense.php?success=1');
                    exit();
                } else {
                    throw new Exception($connection->error);
                }
                
                $stmt->close();
            }
            
            $connection->close();
            
        } catch (Exception $e) {
            $errors['general'] = 'Server error! Please try again later.';
        }
    }
    
    if (!$validation_ok) {
        $_SESSION['form_data'] = [
            'amount' => $amount,
            'date' => $date,
            'payment_method_id' => $payment_method_id,
            'category_id' => $category_id,
            'comment' => $comment
        ];
    }
}

$form_data = isset($_SESSION['form_data']) ? $_SESSION['form_data'] : [];
unset($_SESSION['form_data']);

$form_token = bin2hex(random_bytes(32));
$_SESSION['form_token'] = $form_token;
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
    <title>Add Expense</title>
  </head>
  <body>
    <header>
      <nav class="navbar-custom" aria-label="Main navigation">
        <div class="container d-flex justify-content-between align-items-center">

          <a href="dashboard.php" class="navbar-brand"></a>

          <ul class="nav d-none d-lg-flex">
          <li class="nav-item"><a class="nav-link text-white" href="add_income.php">Add Income</a></li>
          <li class="nav-item"><a class="nav-link text-white active" href="add_expense.php">Add Expense</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="dashboard.php">View Balance</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="settings.html">Settings</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="logout.php">Log out</a></li>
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
        <li><a href="settings.html">Settings</a></li>
        <li><a href="logout.php">Log out</a></li>
      </ul>
    </nav>

    <main class="container">
      <section class="budget-hero text-center">
        <h1 class="display-5 fw-bold">Add Expense</h1>
        <div class="col-lg-8 mx-auto">
          
          <?php if (!empty($success)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              <?php echo htmlspecialchars($success); ?>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          <?php endif; ?>

          <?php if (isset($errors['general'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              <?php echo htmlspecialchars($errors['general']); ?>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          <?php endif; ?>

          <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
            <form method="POST" action="add_expense.php" id="expenseForm" class="needs-validation" novalidate>
              <input type="hidden" name="form_token" value="<?php echo htmlspecialchars($form_token); ?>">
              
              <div class="mb-3">
                <label for="amount" class="form-label">Amount (€)</label>
                <input
                  type="number"
                  class="form-control <?php echo isset($errors['amount']) ? 'is-invalid' : ''; ?>"
                  id="amount"
                  name="amount"
                  placeholder="Enter amount"
                  required
                  min="0.01"
                  step="0.01"
                  value="<?php echo isset($form_data['amount']) ? htmlspecialchars($form_data['amount']) : ''; ?>"
                />
                <?php if (isset($errors['amount'])): ?>
                  <div class="invalid-feedback d-block">
                    <?php echo htmlspecialchars($errors['amount']); ?>
                  </div>
                <?php else: ?>
                  <div class="invalid-feedback">Please enter a valid amount.</div>
                <?php endif; ?>
              </div>

              <div class="mb-3">
                <label for="date" class="form-label">Date</label>
                <input 
                  type="date" 
                  class="form-control <?php echo isset($errors['date']) ? 'is-invalid' : ''; ?>" 
                  id="date" 
                  name="date"
                  required
                  max="<?php echo date('Y-m-d'); ?>"
                  value="<?php echo isset($form_data['date']) ? htmlspecialchars($form_data['date']) : date('Y-m-d'); ?>"
                />
                <?php if (isset($errors['date'])): ?>
                  <div class="invalid-feedback d-block">
                    <?php echo htmlspecialchars($errors['date']); ?>
                  </div>
                <?php else: ?>
                  <div class="invalid-feedback">Please select a date.</div>
                <?php endif; ?>
              </div>

              <div class="mb-3">
                <label for="paymentMethod" class="form-label">Payment Method</label>
                <select class="form-select <?php echo isset($errors['paymentMethod']) ? 'is-invalid' : ''; ?>" id="paymentMethod" name="paymentMethod" required>
                  <option value="" disabled <?php echo empty($form_data['payment_method_id']) ? 'selected' : ''; ?>>Select payment method</option>
                  <?php foreach ($user_payment_methods as $method): ?>
                    <option value="<?php echo $method['id']; ?>" <?php echo (isset($form_data['payment_method_id']) && $form_data['payment_method_id'] == $method['id']) ? 'selected' : ''; ?>>
                      <?php echo htmlspecialchars($method['name']); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <?php if (isset($errors['paymentMethod'])): ?>
                  <div class="invalid-feedback d-block">
                    <?php echo htmlspecialchars($errors['paymentMethod']); ?>
                  </div>
                <?php else: ?>
                  <div class="invalid-feedback">Please select a payment method.</div>
                <?php endif; ?>
              </div>

              <div class="mb-3">
                <label for="category" class="form-label">Category</label>
                <select class="form-select <?php echo isset($errors['category']) ? 'is-invalid' : ''; ?>" id="category" name="category" required>
                  <option value="" disabled <?php echo empty($form_data['category_id']) ? 'selected' : ''; ?>>Select category</option>
                  <?php foreach ($user_categories as $category): ?>
                    <option value="<?php echo $category['id']; ?>" <?php echo (isset($form_data['category_id']) && $form_data['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                      <?php echo htmlspecialchars($category['name']); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <?php if (isset($errors['category'])): ?>
                  <div class="invalid-feedback d-block">
                    <?php echo htmlspecialchars($errors['category']); ?>
                  </div>
                <?php else: ?>
                  <div class="invalid-feedback">Please select a category.</div>
                <?php endif; ?>
              </div>

              <div class="mb-3">
                <label for="comment" class="form-label">Comment (optional)</label>
                <textarea 
                  class="form-control <?php echo isset($errors['comment']) ? 'is-invalid' : ''; ?>" 
                  id="comment" 
                  name="comment"
                  rows="3" 
                  placeholder="Add a comment about this expense..."
                  maxlength="100"
                ><?php echo isset($form_data['comment']) ? htmlspecialchars($form_data['comment']) : ''; ?></textarea>
                <small class="text-muted">Maximum 100 characters</small>
                <?php if (isset($errors['comment'])): ?>
                  <div class="invalid-feedback d-block">
                    <?php echo htmlspecialchars($errors['comment']); ?>
                  </div>
                <?php endif; ?>
              </div>

              <button type="submit" class="btn btn-primary">Add Expense</button>
            </form>
          </div>
        </div>
      </section>
    </main>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
    <script src="menu.js"></script>
    <script src="validation_add_expense.js"></script>
  </body>
</html>