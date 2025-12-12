<?php
session_start();

if (!isset($_SESSION['logged'])) {
    header('Location: homepage.html');
    exit();
}

require_once 'connect.php';
mysqli_report(MYSQLI_REPORT_STRICT);

$user_id = $_SESSION['user_id'];
$incomes = [];
$expenses = [];

$period = $_GET['period'] ?? 'currentMonth';
$custom_start = $_GET['custom_start'] ?? '';
$custom_end = $_GET['custom_end'] ?? '';

$today = new DateTime();

switch ($period) {
    case 'previousMonth':
        $date_begin = (new DateTime('first day of last month'))->format('Y-m-d');
        $date_end = (new DateTime('last day of last month'))->format('Y-m-d');
        break;
    
    case 'currentYear':
        $date_begin = $today->format('Y') . '-01-01';
        $date_end = $today->format('Y') . '-12-31';
        break;
    
    case 'custom':
        if (!empty($custom_start) && !empty($custom_end)) {
            $date_begin = $custom_start;
            $date_end = $custom_end;
        } else {
            $date_begin = $today->format('Y-m-01');
            $date_end = $today->format('Y-m-t');
        }
        break;
    
    case 'currentMonth':
    default:
        $date_begin = $today->format('Y-m-01');
        $date_end = $today->format('Y-m-t');
        break;
}

try {
    $connection = new mysqli($host, $db_user, $db_password, $db_name);
    
    if ($connection->connect_errno != 0) {
        throw new Exception(mysqli_connect_errno());
    }
    
    $sql_incomes = "
        SELECT incomes_category_assigned_to_users.name AS category,
               SUM(incomes.amount) AS amount
        FROM incomes_category_assigned_to_users
        INNER JOIN incomes ON incomes.income_category_assigned_to_user_id = incomes_category_assigned_to_users.id
        WHERE incomes.user_id = ?
          AND incomes.date_of_income BETWEEN ? AND ?
        GROUP BY incomes.income_category_assigned_to_user_id
        ORDER BY amount DESC
    ";

    $stmt_incomes = $connection->prepare($sql_incomes);
    $stmt_incomes->bind_param('iss', $user_id, $date_begin, $date_end);
    $stmt_incomes->execute();
    $result_incomes = $stmt_incomes->get_result();
    $incomes = $result_incomes->fetch_all(MYSQLI_ASSOC);
    $stmt_incomes->close();

    $sql_expenses = "
        SELECT expenses_category_assigned_to_users.name AS category,
               SUM(expenses.amount) AS amount
        FROM expenses_category_assigned_to_users
        INNER JOIN expenses ON expenses.expense_category_assigned_to_user_id = expenses_category_assigned_to_users.id
        WHERE expenses.user_id = ?
          AND expenses.date_of_expense BETWEEN ? AND ?
        GROUP BY expenses.expense_category_assigned_to_user_id
        ORDER BY amount DESC
    ";

    $stmt_expenses = $connection->prepare($sql_expenses);
    $stmt_expenses->bind_param('iss', $user_id, $date_begin, $date_end);
    $stmt_expenses->execute();
    $result_expenses = $stmt_expenses->get_result();
    $expenses = $result_expenses->fetch_all(MYSQLI_ASSOC);
    $stmt_expenses->close();
    
    $connection->close();
    
} catch (Exception $e) {
    $incomes = [];
    $expenses = [];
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
  crossorigin="anonymous"
/>
<link rel="stylesheet" href="style.css">
<title>View Balance</title>
</head>
<body>

<header>
   <nav class="navbar-custom" aria-label="Main navigation">
        <div class="container d-flex justify-content-between align-items-center">
          
          <a href="homepage.html" class="navbar-brand"></a>

          <ul class="nav d-none d-lg-flex">
          <li class="nav-item"><a class="nav-link text-white active" href="add_income.php">Add Income</a></li>
          <li class="nav-item"><a class="nav-link text-white active" href="add_expense.php">Add Expense</a></li>
          <li class="nav-item"><a class="nav-link text-white active" href="dashboard.php">View Balance</a></li>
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
</header>

<main class="container" id="main-content">
  <section class="budget-hero text-center">
    <h1 class="display-5 fw-bold">See your Balance</h1>

    <article class="col-lg-8 mx-auto">

      <form method="GET" action="dashboard.php" id="periodForm">
        <section class="d-flex justify-content-between align-items-center mb-3">
          <h2>Choose Period</h2>
          <div>
            <label for="periodSelect" class="visually-hidden">Select period</label>
            <select class="form-select" id="periodSelect" name="period" style="width: 200px;">
              <option value="currentMonth" <?php echo $period === 'currentMonth' ? 'selected' : ''; ?>>Current Month</option>
              <option value="previousMonth" <?php echo $period === 'previousMonth' ? 'selected' : ''; ?>>Previous Month</option>
              <option value="currentYear" <?php echo $period === 'currentYear' ? 'selected' : ''; ?>>Current Year</option>
              <option value="custom" <?php echo $period === 'custom' ? 'selected' : ''; ?>>Custom</option>
            </select>
          </div>
        </section>
      </form>

      <section class="row" aria-labelledby="income-expense-tables">
        <div class="col-md-6 mb-4">
          <h3>Income</h3>
          <table class="table table-striped">
            <thead>
              <tr><th>Category</th><th>Amount</th></tr>
            </thead>
            <tbody id="incomeTable">
            </tbody>
          </table>
        </div>

        <div class="col-md-6 mb-4">
          <h3>Expenses</h3>
          <table class="table table-striped">
            <thead>
              <tr><th>Category</th><th>Amount</th></tr>
            </thead>
            <tbody id="expenseTable">
              <?php if (empty($expenses)): ?>
              <tr><td colspan="2" class="text-center">No expense data for this period</td></tr>
              <?php else: ?>
                <?php foreach ($expenses as $expense): ?>
                <tr>
                  <td><?php echo htmlspecialchars($expense['category']); ?></td>
                  <td>€<?php echo number_format($expense['amount'], 2); ?></td>
                </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </section>

      <section class="balance mb-3 text-center" id="balanceText" aria-live="polite"></section>

      <section aria-labelledby="chart-heading">
        <h2 id="chart-heading">Income vs Expenses</h2>
        <canvas id="chartjs-pie" width="400" height="400" role="img" aria-label="Chart comparing income and expenses"></canvas>
      </section>

    </article>
  </section>
</main>

<div class="modal fade" id="customDateModal" tabindex="-1" aria-labelledby="customDateModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="GET" action="dashboard.php" id="customDateForm" class="modal-content">
      <input type="hidden" name="period" value="custom">
      <header class="modal-header">
        <h5 class="modal-title" id="customDateModalLabel">Select Custom Date Range</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </header>
      <div class="modal-body">
        <div class="mb-3">
          <label for="startDate" class="form-label">Start Date</label>
          <input type="date" class="form-control" id="startDate" name="custom_start" value="<?php echo htmlspecialchars($custom_start); ?>" required>
        </div>
        <div class="mb-3">
          <label for="endDate" class="form-label">End Date</label>
          <input type="date" class="form-control" id="endDate" name="custom_end" value="<?php echo htmlspecialchars($custom_end); ?>" required>
        </div>
      </div>
      <footer class="modal-footer">
        <button type="submit" class="btn btn-primary">Apply</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </footer>
    </form>
  </div>
</div>

<script>
window.dashboardData = {
    incomes: <?php echo json_encode($incomes); ?>,
    expenses: <?php echo json_encode($expenses); ?>,
    period: '<?php echo $period; ?>',
    dateBegin: '<?php echo $date_begin; ?>',
    dateEnd: '<?php echo $date_end; ?>'
};
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script
  src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
  crossorigin="anonymous"
></script>
<script src="script_dashboard.js"></script>
<script src="menu.js"></script>
</body>
</html>