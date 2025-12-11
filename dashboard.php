<?php

	session_start();
	
	if (!isset($_SESSION['logged']))
	{
		header('Location: homepage.php');
		exit();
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
        <li><a href="log_in.php">Settings</a></li>
        <li><a href="logout.php">Log out</a></li>
      </ul>
    </nav>
</header>

<main class="container" id="main-content">
  <section class="budget-hero text-center">
    <h1 class="display-5 fw-bold">See your Balance</h1>

    <article class="col-lg-8 mx-auto">

      <section class="d-flex justify-content-between align-items-center mb-3">
        <h2>Choose Period</h2>
        <div>
          <label for="periodSelect" class="visually-hidden">Select period</label>
          <select class="form-select" id="periodSelect" style="width: 200px;">
            <option value="currentMonth" selected>Current Month</option>
            <option value="previousMonth">Previous Month</option>
            <option value="currentYear">Current Year</option>
            <option value="custom">Custom</option>
          </select>
        </div>
      </section>

      <section class="row" aria-labelledby="income-expense-tables">
        <div class="col-md-6 mb-4">
          <h3>Income</h3>
          <table class="table table-striped">
            <thead>
              <tr><th>Category</th><th>Amount</th></tr>
            </thead>
            <tbody id="incomeTable"></tbody>
          </table>
        </div>

        <div class="col-md-6 mb-4">
          <h3>Expenses</h3>
          <table class="table table-striped">
            <thead>
              <tr><th>Category</th><th>Amount</th></tr>
            </thead>
            <tbody id="expenseTable"></tbody>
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
    <form id="customDateForm" class="modal-content">
      <header class="modal-header">
        <h5 class="modal-title" id="customDateModalLabel">Select Custom Date Range</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </header>
      <div class="modal-body">
        <div class="mb-3">
          <label for="startDate" class="form-label">Start Date</label>
          <input type="date" class="form-control" id="startDate" required>
        </div>
        <div class="mb-3">
          <label for="endDate" class="form-label">End Date</label>
          <input type="date" class="form-control" id="endDate" required>
        </div>
      </div>
      <footer class="modal-footer">
        <button type="submit" class="btn btn-primary">Apply</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </footer>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script
  src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
  crossorigin="anonymous"
></script>
<script src="script_dashboard.js"></script>
<script src="menu.js"></script>
</body>
</html>
