const form = document.getElementById('loginForm');
const emailInput = document.getElementById('floatingInput');
const passwordInput = document.getElementById('floatingPassword');
const errorMsg = document.getElementById('errorMsg');

form.addEventListener('submit', function(event) {
  event.preventDefault();
  event.stopPropagation();

  errorMsg.style.display = 'none';

  let isValid = true;

  const emailValue = emailInput.value.trim();
  if (!/^\S+@\S+\.\S+$/.test(emailValue)) {
    isValid = false;
    emailInput.classList.add('is-invalid');
  } else {
    emailInput.classList.remove('is-invalid');
    emailInput.classList.add('is-valid');
  }

  const passwordValue = passwordInput.value.trim();
  if (passwordValue.length < 6) {
    isValid = false;
    passwordInput.classList.add('is-invalid');
  } else {
    passwordInput.classList.remove('is-invalid');
    passwordInput.classList.add('is-valid');
  }

  if (isValid) {
    let successMsg = document.createElement('div');
    successMsg.className = 'alert alert-success mt-3';
    successMsg.textContent = "Login successful! Redirecting to dashboard...";
    form.appendChild(successMsg);

    setTimeout(() => {
      window.location.href = "dashboard.html";
    }, 3000);
  } else {
    errorMsg.style.display = 'block';
    errorMsg.textContent = "Invalid email or password.";
  }
});
