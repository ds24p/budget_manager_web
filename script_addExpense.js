const form = document.getElementById('expenseForm');

form.addEventListener('submit', function (event) {
  event.preventDefault();
  event.stopPropagation();

  if (form.checkValidity()) {
    form.classList.add('was-validated');

    let message = document.createElement('div');
    message.className = 'alert alert-success mt-3';
    message.textContent = "Expense added successfully! Redirecting to dashboard...";
    form.appendChild(message);

    setTimeout(() => {
      window.location.href = "dashboard.html";
    }, 3000);
  } else {
    form.classList.add('was-validated');
  }
});