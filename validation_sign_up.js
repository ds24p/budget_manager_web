document.addEventListener("DOMContentLoaded", function () {
  const signUpForm = document.getElementById("signupForm");
  const firstName = document.getElementById("firstName");
  const email = document.getElementById("email");
  const password1 = document.getElementById("password1");
  const password2 = document.getElementById("password2");

  if (!signUpForm || !firstName || !email || !password1 || !password2) {
    return;
  }

  firstName.addEventListener("input", function() {
    validateFirstName();
  });

  firstName.addEventListener("blur", function() {
    validateFirstName();
  });

  email.addEventListener("input", function() {
    validateEmail();
  });

  email.addEventListener("blur", function() {
    validateEmail();
  });

  password1.addEventListener("input", function() {
    validatePassword1();
    if (password2.value.length > 0) {
      validatePassword2();
    }
  });

  password1.addEventListener("blur", function() {
    validatePassword1();
  });

  password2.addEventListener("input", function() {
    validatePassword2();
  });

  password2.addEventListener("blur", function() {
    validatePassword2();
  });

  signUpForm.addEventListener("submit", function (event) {
    const isFirstNameValid = validateFirstName();
    const isEmailValid = validateEmail();
    const isPassword1Valid = validatePassword1();
    const isPassword2Valid = validatePassword2();

    const isValid = isFirstNameValid && isEmailValid && isPassword1Valid && isPassword2Valid;

    if (!isValid) {
      event.preventDefault();
      signUpForm.classList.add("was-validated");
      return false;
    }
  });

  function validateFirstName() {
    const value = firstName.value.trim();
    clearError(firstName);

    if (value.length === 0) {
      return false;
    }

    if (value.length < 3) {
      showError(firstName, "Name is too short (min 3 characters)");
      return false;
    }

    if (value.length > 20) {
      showError(firstName, "Name is too long (max 20 characters)");
      return false;
    }

    if (!/^[a-zA-Z0-9]+$/.test(value)) {
      showError(firstName, "Name can contain only latin characters and numbers");
      return false;
    }

    showSuccess(firstName);
    return true;
  }

  function validateEmail() {
    const value = email.value.trim();
    clearError(email);

    if (value.length === 0) {
      return false;
    }

    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(value)) {
      showError(email, "Enter correct email address");
      return false;
    }

    showSuccess(email);
    return true;
  }

  function validatePassword1() {
    const value = password1.value;
    clearError(password1);

    if (value.length === 0) {
      return false;
    }

    if (value.length < 8) {
      showError(password1, "Password is too short (min 8 characters)");
      return false;
    }

    if (value.length > 20) {
      showError(password1, "Password is too long (max 20 characters)");
      return false;
    }

    showSuccess(password1);
    return true;
  }

  function validatePassword2() {
    const value = password2.value;
    clearError(password2);

    if (value.length === 0) {
      return false;
    }

    if (value !== password1.value) {
      showError(password2, "Passwords are not identical");
      return false;
    }

    showSuccess(password2);
    return true;
  }

  function showError(input, message) {
    const existingError = input.parentElement.querySelector(".invalid-feedback.js-error");
    if (existingError) {
      existingError.remove();
    }

    const errorDiv = document.createElement("div");
    errorDiv.className = "invalid-feedback js-error d-block";
    errorDiv.textContent = message;
    input.parentElement.appendChild(errorDiv);
    input.classList.add("is-invalid");
    input.classList.remove("is-valid");
  }

  function showSuccess(input) {
    const existingError = input.parentElement.querySelector(".invalid-feedback.js-error");
    if (existingError) {
      existingError.remove();
    }

    input.classList.remove("is-invalid");
    input.classList.add("is-valid");
  }

  function clearError(input) {
    const jsError = input.parentElement.querySelector(".invalid-feedback.js-error");
    if (jsError) {
      jsError.remove();
    }
    input.classList.remove("is-invalid");
    input.classList.remove("is-valid");
  }
});